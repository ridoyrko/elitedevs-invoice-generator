<?php
namespace EliteDevs\InvoiceGenerator\Frontend;

class InvoiceForm
{
    public function __construct()
    {
        add_action('wp_ajax_generate_invoice_preview', [$this, 'generate_preview']);
        add_action('wp_ajax_nopriv_generate_invoice_preview', [$this, 'generate_preview']);
        add_action('wp_ajax_download_invoice_pdf', [$this, 'download_pdf']);
        add_action('wp_ajax_nopriv_download_invoice_pdf', [$this, 'download_pdf']);
        add_action('wp_ajax_save_invoice', [$this, 'save_invoice']);
        add_action('wp_ajax_nopriv_save_invoice', [$this, 'save_invoice']);
    }

    public static function render_form()
    {
        // Check if user is logged in and has admin capabilities
        if (!is_user_logged_in()) {
            // Redirect to login page
            $login_url = wp_login_url(get_permalink());
            return sprintf(
                '<div style="text-align: center; padding: 40px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; margin: 20px 0;">
                    <h2 style="color: #856404;">%s</h2>
                    <p style="color: #856404;">%s</p>
                    <a href="%s" style="display: inline-block; padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; margin-top: 10px;">%s</a>
                </div>',
                esc_html__('Access Denied', 'elitedevs-invoice-generator'),
                esc_html__('You must be logged in to access this page.', 'elitedevs-invoice-generator'),
                esc_url($login_url),
                esc_html__('Login', 'elitedevs-invoice-generator')
            );
        }

        if (!current_user_can('manage_options')) {
            // Show access denied message for logged-in non-admins
            return sprintf(
                '<div style="text-align: center; padding: 40px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; margin: 20px 0;">
                    <h2 style="color: #721c24;">%s</h2>
                    <p style="color: #721c24;">%s</p>
                    <a href="%s" style="display: inline-block; padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; margin-top: 10px;">%s</a>
                </div>',
                esc_html__('Access Denied', 'elitedevs-invoice-generator'),
                esc_html__('You do not have permission to access this page. Only administrators can create invoices.', 'elitedevs-invoice-generator'),
                esc_url(home_url()),
                esc_html__('Go to Homepage', 'elitedevs-invoice-generator')
            );
        }

        ob_start();
        include ELITEDEVS_INVOICE_PLUGIN_DIR . 'frontend/views/invoice-form.php';
        return ob_get_clean();
    }

    public function generate_preview()
    {
        check_ajax_referer('elitedevs_invoice_nonce', 'nonce');

        // Check if user has admin capabilities
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to access this feature.', 'elitedevs-invoice-generator')]);
        }

        $data = [
            'client_name' => sanitize_text_field($_POST['client_name'] ?? ''),
            'client_email' => sanitize_email($_POST['client_email'] ?? ''),
            'client_phone' => sanitize_text_field($_POST['client_phone'] ?? ''),
            'client_address' => sanitize_textarea_field($_POST['client_address'] ?? ''),
            'invoice_date' => sanitize_text_field($_POST['invoice_date'] ?? ''),
            'due_date' => sanitize_text_field($_POST['due_date'] ?? ''),
            'items' => isset($_POST['items']) ? $this->sanitize_items($_POST['items']) : [],
            'notes' => sanitize_textarea_field($_POST['notes'] ?? ''),
        ];

        // Get company settings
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

        // Generate invoice number
        $invoice_number = $this->generate_invoice_number();

        // Calculate totals
        $calculations = $this->calculate_totals($data['items'], $company_data['tax_enabled'], $company_data['tax_rate']);

        ob_start();
        include ELITEDEVS_INVOICE_PLUGIN_DIR . 'frontend/views/invoice-preview.php';
        $html = ob_get_clean();

        wp_send_json_success([
            'html' => $html,
            'invoice_number' => $invoice_number,
        ]);
    }

    private function sanitize_items($items)
    {
        $sanitized = [];
        foreach ($items as $item) {
            $sanitized[] = [
                'description' => sanitize_text_field($item['description'] ?? ''),
                'quantity' => floatval($item['quantity'] ?? 0),
                'price' => floatval($item['price'] ?? 0),
            ];
        }
        return $sanitized;
    }

    private function generate_invoice_number()
    {
        $auto_generate = get_option('elitedevs_invoice_auto_invoice_number', 'yes');

        if ($auto_generate === 'yes') {
            $prefix = get_option('elitedevs_invoice_invoice_prefix', 'INV-');
            $current = get_option('elitedevs_invoice_current_invoice_number', '1000');

            // Increment for next time
            update_option('elitedevs_invoice_current_invoice_number', intval($current) + 1);

            return $prefix . $current;
        }

        return '';
    }

    private function calculate_totals($items, $tax_enabled, $tax_rate)
    {
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += $item['quantity'] * $item['price'];
        }

        $tax = 0;
        if ($tax_enabled === 'yes') {
            $tax = ($subtotal * floatval($tax_rate)) / 100;
        }

        $total = $subtotal + $tax;

        return [
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ];
    }

    public function download_pdf()
    {
        check_ajax_referer('elitedevs_invoice_nonce', 'nonce');

        // Check if user has admin capabilities
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to access this feature.', 'elitedevs-invoice-generator'));
        }

        // Get form data
        $data = [
            'client_name' => sanitize_text_field($_POST['client_name'] ?? ''),
            'client_email' => sanitize_email($_POST['client_email'] ?? ''),
            'client_phone' => sanitize_text_field($_POST['client_phone'] ?? ''),
            'client_address' => sanitize_textarea_field($_POST['client_address'] ?? ''),
            'invoice_date' => sanitize_text_field($_POST['invoice_date'] ?? ''),
            'due_date' => sanitize_text_field($_POST['due_date'] ?? ''),
            'invoice_number' => sanitize_text_field($_POST['invoice_number'] ?? ''),
            'items' => isset($_POST['items']) ? $this->sanitize_items($_POST['items']) : [],
            'notes' => sanitize_textarea_field($_POST['notes'] ?? ''),
        ];

        // Get company settings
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

        // Calculate totals
        $calculations = $this->calculate_totals($data['items'], $company_data['tax_enabled'], $company_data['tax_rate']);

        // Generate PDF
        $pdf_generator = new \EliteDevs\InvoiceGenerator\PDF_Generator($data, $company_data, $calculations);
        $pdf_generator->generate();

        // The PDF_Generator->generate() method outputs the PDF and exits
        exit;
    }

    /**
     * Save invoice to database
     * Called when user clicks "Save Invoice" button
     */
    public function save_invoice()
    {
        check_ajax_referer('elitedevs_invoice_nonce', 'nonce');

        // Check if user has admin capabilities
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to access this feature.', 'elitedevs-invoice-generator')]);
        }

        // Get form data
        $data = [
            'client_name' => sanitize_text_field($_POST['client_name'] ?? ''),
            'client_email' => sanitize_email($_POST['client_email'] ?? ''),
            'client_phone' => sanitize_text_field($_POST['client_phone'] ?? ''),
            'client_address' => sanitize_textarea_field($_POST['client_address'] ?? ''),
            'invoice_date' => sanitize_text_field($_POST['invoice_date'] ?? ''),
            'due_date' => sanitize_text_field($_POST['due_date'] ?? ''),
            'invoice_number' => sanitize_text_field($_POST['invoice_number'] ?? ''),
            'items' => isset($_POST['items']) ? $this->sanitize_items($_POST['items']) : [],
            'notes' => sanitize_textarea_field($_POST['notes'] ?? ''),
        ];

        // Get company settings for tax calculation
        $tax_enabled = get_option('elitedevs_invoice_tax_enabled', 'no');
        $tax_rate = get_option('elitedevs_invoice_tax_rate', '0');

        // Calculate totals
        $calculations = $this->calculate_totals($data['items'], $tax_enabled, $tax_rate);

        // Prepare invoice data for database
        $invoice_data = array_merge($data, [
            'subtotal' => $calculations['subtotal'],
            'tax_amount' => $calculations['tax'],
            'total_amount' => $calculations['total'],
            'status' => 'pending',
        ]);

        // Save to database
        $invoice_manager = new \EliteDevs\InvoiceGenerator\Invoice_Manager();

        // Check if invoice number already exists
        if ($invoice_manager->invoice_number_exists($data['invoice_number'])) {
            wp_send_json_error([
                'message' => __('Invoice number already exists. Please generate a new invoice.', 'elitedevs-invoice-generator'),
            ]);
        }

        $invoice_id = $invoice_manager->create_invoice($invoice_data);

        if ($invoice_id) {
            wp_send_json_success([
                'message' => __('Invoice saved successfully!', 'elitedevs-invoice-generator'),
                'invoice_id' => $invoice_id,
                'redirect_url' => admin_url('admin.php?page=elitedevs-invoices&action=view&invoice_id=' . $invoice_id),
            ]);
        } else {
            wp_send_json_error([
                'message' => __('Failed to save invoice. Please try again.', 'elitedevs-invoice-generator'),
            ]);
        }
    }
}
