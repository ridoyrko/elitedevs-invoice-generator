<?php
namespace EliteDevs\InvoiceGenerator\Admin;

class AdminMenu
{
    public function __construct()
    {
        add_action('admin_menu', [$this, 'add_menu_pages']);
        add_action('admin_init', [$this, 'handle_invoice_actions']);
    }

    public function add_menu_pages()
    {
        add_menu_page(
            __('Invoice Generator', 'elitedevs-invoice-generator'),
            __('Invoices', 'elitedevs-invoice-generator'),
            'manage_options',
            'elitedevs-invoices',
            [$this, 'render_invoices_page'],
            'dashicons-media-spreadsheet',
            30
        );

        add_submenu_page(
            'elitedevs-invoices',
            __('All Invoices', 'elitedevs-invoice-generator'),
            __('All Invoices', 'elitedevs-invoice-generator'),
            'manage_options',
            'elitedevs-invoices',
            [$this, 'render_invoices_page']
        );

        add_submenu_page(
            'elitedevs-invoices',
            __('Settings', 'elitedevs-invoice-generator'),
            __('Settings', 'elitedevs-invoice-generator'),
            'manage_options',
            'elitedevs-invoice-settings',
            [$this, 'render_settings_page']
        );

        add_submenu_page(
            'elitedevs-invoices',
            __('How to Use', 'elitedevs-invoice-generator'),
            __('How to Use', 'elitedevs-invoice-generator'),
            'manage_options',
            'elitedevs-invoice-help',
            [$this, 'render_help_page']
        );
    }

    public function render_settings_page()
    {
        include ELITEDEVS_INVOICE_PLUGIN_DIR . 'admin/views/settings-page.php';
    }

    public function render_help_page()
    {
        include ELITEDEVS_INVOICE_PLUGIN_DIR . 'admin/views/help-page.php';
    }

    public function render_invoices_page()
    {
        // Check if we're viewing/editing a specific invoice
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : '';
        $invoice_id = isset($_GET['invoice_id']) ? intval($_GET['invoice_id']) : 0;

        if ($action === 'view' && $invoice_id) {
            include ELITEDEVS_INVOICE_PLUGIN_DIR . 'admin/views/view-invoice.php';
        } elseif ($action === 'edit' && $invoice_id) {
            include ELITEDEVS_INVOICE_PLUGIN_DIR . 'admin/views/edit-invoice.php';
        } else {
            include ELITEDEVS_INVOICE_PLUGIN_DIR . 'admin/views/invoices-list.php';
        }
    }

    public function handle_invoice_actions()
    {
        // Only handle actions on our invoice pages
        if (!isset($_GET['page']) || $_GET['page'] !== 'elitedevs-invoices') {
            return;
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        // Handle delete action
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['invoice_id'])) {
            $invoice_id = intval($_GET['invoice_id']);

            if (!wp_verify_nonce($_GET['_wpnonce'], 'delete_invoice_' . $invoice_id)) {
                wp_die(__('Security check failed', 'elitedevs-invoice-generator'));
            }

            $invoice_manager = new \EliteDevs\InvoiceGenerator\Invoice_Manager();
            if ($invoice_manager->delete_invoice($invoice_id)) {
                set_transient('elitedevs_invoice_admin_notice', __('Invoice deleted successfully.', 'elitedevs-invoice-generator'), 30);
            } else {
                set_transient('elitedevs_invoice_admin_notice', __('Failed to delete invoice.', 'elitedevs-invoice-generator'), 30);
            }

            wp_safe_redirect(admin_url('admin.php?page=elitedevs-invoices'));
            exit;
        }

        // Handle quick status change
        if (isset($_GET['action']) && $_GET['action'] === 'quick_status' && isset($_GET['invoice_id']) && isset($_GET['status'])) {
            $invoice_id = intval($_GET['invoice_id']);
            $new_status = sanitize_text_field($_GET['status']);

            if (!wp_verify_nonce($_GET['_wpnonce'], 'quick_status_' . $invoice_id)) {
                wp_die(__('Security check failed', 'elitedevs-invoice-generator'));
            }

            // Validate status
            $valid_statuses = ['pending', 'sent', 'paid', 'cancelled'];
            if (!in_array($new_status, $valid_statuses)) {
                wp_die(__('Invalid status', 'elitedevs-invoice-generator'));
            }

            $invoice_manager = new \EliteDevs\InvoiceGenerator\Invoice_Manager();
            if ($invoice_manager->update_invoice($invoice_id, ['status' => $new_status])) {
                $status_labels = [
                    'pending' => __('Pending', 'elitedevs-invoice-generator'),
                    'sent' => __('Sent', 'elitedevs-invoice-generator'),
                    'paid' => __('Paid', 'elitedevs-invoice-generator'),
                    'cancelled' => __('Cancelled', 'elitedevs-invoice-generator'),
                ];
                set_transient('elitedevs_invoice_admin_notice', sprintf(__('Invoice status updated to %s.', 'elitedevs-invoice-generator'), $status_labels[$new_status]), 30);
            } else {
                set_transient('elitedevs_invoice_admin_notice', __('Failed to update invoice status.', 'elitedevs-invoice-generator'), 30);
            }

            wp_safe_redirect(admin_url('admin.php?page=elitedevs-invoices'));
            exit;
        }

        // Handle PDF download
        if (isset($_GET['action']) && $_GET['action'] === 'download_pdf' && isset($_GET['invoice_id'])) {
            $invoice_id = intval($_GET['invoice_id']);

            if (!isset($_GET['nonce']) || !wp_verify_nonce($_GET['nonce'], 'download_pdf_' . $invoice_id)) {
                wp_die(__('Security check failed', 'elitedevs-invoice-generator'));
            }

            $this->generate_invoice_pdf($invoice_id);
        }
    }

    private function generate_invoice_pdf($invoice_id)
    {
        $invoice_manager = new \EliteDevs\InvoiceGenerator\Invoice_Manager();
        $invoice = $invoice_manager->get_invoice($invoice_id);

        if (!$invoice) {
            wp_die(__('Invoice not found', 'elitedevs-invoice-generator'));
        }

        // Prepare data for PDF generator
        $data = [
            'invoice_number' => $invoice->invoice_number,
            'client_name' => $invoice->client_name,
            'client_email' => $invoice->client_email,
            'client_phone' => $invoice->client_phone,
            'client_address' => $invoice->client_address,
            'invoice_date' => $invoice->invoice_date,
            'due_date' => $invoice->due_date,
            'items' => $invoice->items,
            'notes' => $invoice->notes,
        ];

        $company_data = [
            'company_name' => get_option('elitedevs_invoice_company_name', ''),
            'company_address' => get_option('elitedevs_invoice_company_address', ''),
            'company_phone' => get_option('elitedevs_invoice_company_phone', ''),
            'company_email' => get_option('elitedevs_invoice_company_email', ''),
            'company_logo' => get_option('elitedevs_invoice_company_logo', ''),
            'signature_image' => get_option('elitedevs_invoice_signature_image', ''),
            'footer_text' => get_option('elitedevs_invoice_default_footer_text', ''),
            'currency_symbol' => get_option('elitedevs_invoice_currency_symbol', '$'),
            'currency_position' => get_option('elitedevs_invoice_currency_position', 'before'),
            'tax_enabled' => get_option('elitedevs_invoice_tax_enabled', 'no'),
            'tax_label' => get_option('elitedevs_invoice_tax_label', 'Tax'),
            'tax_rate' => get_option('elitedevs_invoice_tax_rate', '0'),
        ];

        $calculations = [
            'subtotal' => $invoice->subtotal,
            'tax' => $invoice->tax_amount,
            'total' => $invoice->total_amount,
        ];

        $pdf_generator = new \EliteDevs\InvoiceGenerator\PDF_Generator($data, $company_data, $calculations);
        $pdf_generator->generate();
    }
}

