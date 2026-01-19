<?php
namespace EliteDevs\InvoiceGenerator\Admin;

use EliteDevs\InvoiceGenerator\Invoice_Manager;
use EliteDevs\InvoiceGenerator\Settings_Helper;

if (!class_exists('WP_List_Table')) {
    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

/**
 * Invoices List Table
 */
class Invoices_List_Table extends \WP_List_Table
{
    private $invoice_manager;

    public function __construct()
    {
        parent::__construct([
            'singular' => 'invoice',
            'plural' => 'invoices',
            'ajax' => false,
        ]);

        $this->invoice_manager = new Invoice_Manager();
    }

    /**
     * Get table columns
     */
    public function get_columns()
    {
        return [
            'cb' => '<input type="checkbox" />',
            'invoice_number' => __('Invoice #', 'elitedevs-invoice-generator'),
            'client_name' => __('Client Name', 'elitedevs-invoice-generator'),
            'client_email' => __('Email', 'elitedevs-invoice-generator'),
            'invoice_date' => __('Invoice Date', 'elitedevs-invoice-generator'),
            'due_date' => __('Due Date', 'elitedevs-invoice-generator'),
            'total_amount' => __('Total', 'elitedevs-invoice-generator'),
            'status' => __('Status', 'elitedevs-invoice-generator'),
            'created_at' => __('Created', 'elitedevs-invoice-generator'),
        ];
    }

    /**
     * Get sortable columns
     */
    public function get_sortable_columns()
    {
        return [
            'invoice_number' => ['invoice_number', false],
            'client_name' => ['client_name', false],
            'invoice_date' => ['invoice_date', false],
            'due_date' => ['due_date', false],
            'total_amount' => ['total_amount', false],
            'status' => ['status', false],
            'created_at' => ['created_at', true], // true = already sorted
        ];
    }

    /**
     * Get bulk actions
     */
    public function get_bulk_actions()
    {
        return [
            'delete' => __('Delete', 'elitedevs-invoice-generator'),
            'mark_pending' => __('Mark as Pending', 'elitedevs-invoice-generator'),
            'mark_sent' => __('Mark as Sent', 'elitedevs-invoice-generator'),
            'mark_paid' => __('Mark as Paid', 'elitedevs-invoice-generator'),
        ];
    }

    /**
     * Process bulk actions
     */
    public function process_bulk_action()
    {
        if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'bulk-' . $this->_args['plural'])) {
            return;
        }

        $action = $this->current_action();

        if (!$action) {
            return;
        }

        $invoice_ids = isset($_POST['invoice']) ? array_map('intval', $_POST['invoice']) : [];

        if (empty($invoice_ids)) {
            return;
        }

        switch ($action) {
            case 'delete':
                foreach ($invoice_ids as $id) {
                    $this->invoice_manager->delete_invoice($id);
                }
                $message = sprintf(
                    _n('%d invoice deleted.', '%d invoices deleted.', count($invoice_ids), 'elitedevs-invoice-generator'),
                    count($invoice_ids)
                );
                break;

            case 'mark_pending':
                foreach ($invoice_ids as $id) {
                    $this->invoice_manager->update_invoice($id, ['status' => 'pending']);
                }
                $message = sprintf(
                    _n('%d invoice marked as pending.', '%d invoices marked as pending.', count($invoice_ids), 'elitedevs-invoice-generator'),
                    count($invoice_ids)
                );
                break;

            case 'mark_sent':
                foreach ($invoice_ids as $id) {
                    $this->invoice_manager->update_invoice($id, ['status' => 'sent']);
                }
                $message = sprintf(
                    _n('%d invoice marked as sent.', '%d invoices marked as sent.', count($invoice_ids), 'elitedevs-invoice-generator'),
                    count($invoice_ids)
                );
                break;

            case 'mark_paid':
                foreach ($invoice_ids as $id) {
                    $this->invoice_manager->update_invoice($id, ['status' => 'paid']);
                }
                $message = sprintf(
                    _n('%d invoice marked as paid.', '%d invoices marked as paid.', count($invoice_ids), 'elitedevs-invoice-generator'),
                    count($invoice_ids)
                );
                break;
        }

        if (isset($message)) {
            set_transient('elitedevs_invoice_admin_notice', $message, 30);
        }

        wp_safe_redirect(remove_query_arg(['action', 'invoice', '_wpnonce', '_wp_http_referer']));
        exit;
    }

    /**
     * Prepare items for display
     */
    public function prepare_items()
    {
        $per_page = 20;
        $current_page = $this->get_pagenum();

        // Get sorting parameters
        $orderby = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'created_at';
        $order = isset($_GET['order']) ? sanitize_text_field($_GET['order']) : 'DESC';

        // Get search parameter
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

        // Get status filter
        $status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';

        // Prepare query args
        $args = [
            'per_page' => $per_page,
            'page' => $current_page,
            'orderby' => $orderby,
            'order' => $order,
            'search' => $search,
            'status' => $status,
        ];

        // Get invoices
        $this->items = $this->invoice_manager->get_invoices($args);

        // Get total count
        $total_items = $this->invoice_manager->get_total_count($args);

        // Set pagination
        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page' => $per_page,
            'total_pages' => ceil($total_items / $per_page),
        ]);

        // Set columns
        $columns = $this->get_columns();
        $hidden = [];
        $sortable = $this->get_sortable_columns();

        $this->_column_headers = [$columns, $hidden, $sortable];
    }

    /**
     * Checkbox column
     */
    public function column_cb($item)
    {
        return sprintf(
            '<input type="checkbox" name="invoice[]" value="%d" />',
            $item->id
        );
    }

    /**
     * Invoice number column with actions
     */
    public function column_invoice_number($item)
    {
        $view_url = add_query_arg([
            'action' => 'view',
            'invoice_id' => $item->id,
        ]);

        $edit_url = add_query_arg([
            'action' => 'edit',
            'invoice_id' => $item->id,
        ]);

        $delete_url = wp_nonce_url(
            add_query_arg([
                'action' => 'delete',
                'invoice_id' => $item->id,
            ]),
            'delete_invoice_' . $item->id
        );

        $pdf_url = add_query_arg([
            'action' => 'download_pdf',
            'invoice_id' => $item->id,
            'nonce' => wp_create_nonce('download_pdf_' . $item->id),
        ]);

        // Quick status change URLs
        $mark_pending_url = wp_nonce_url(
            add_query_arg([
                'action' => 'quick_status',
                'invoice_id' => $item->id,
                'status' => 'pending',
            ]),
            'quick_status_' . $item->id
        );

        $mark_sent_url = wp_nonce_url(
            add_query_arg([
                'action' => 'quick_status',
                'invoice_id' => $item->id,
                'status' => 'sent',
            ]),
            'quick_status_' . $item->id
        );

        $mark_paid_url = wp_nonce_url(
            add_query_arg([
                'action' => 'quick_status',
                'invoice_id' => $item->id,
                'status' => 'paid',
            ]),
            'quick_status_' . $item->id
        );

        $actions = [
            'view' => sprintf('<a href="%s">%s</a>', esc_url($view_url), __('View', 'elitedevs-invoice-generator')),
            'edit' => sprintf('<a href="%s">%s</a>', esc_url($edit_url), __('Edit', 'elitedevs-invoice-generator')),
            'pdf' => sprintf('<a href="%s" target="_blank">%s</a>', esc_url($pdf_url), __('Download PDF', 'elitedevs-invoice-generator')),
        ];

        // Add status change actions based on current status
        if ($item->status !== 'pending') {
            $actions['mark_pending'] = sprintf('<a href="%s">%s</a>', esc_url($mark_pending_url), __('Mark Pending', 'elitedevs-invoice-generator'));
        }
        if ($item->status !== 'sent') {
            $actions['mark_sent'] = sprintf('<a href="%s">%s</a>', esc_url($mark_sent_url), __('Mark Sent', 'elitedevs-invoice-generator'));
        }
        if ($item->status !== 'paid') {
            $actions['mark_paid'] = sprintf('<a href="%s">%s</a>', esc_url($mark_paid_url), __('Mark Paid', 'elitedevs-invoice-generator'));
        }

        $actions['delete'] = sprintf(
            '<a href="%s" onclick="return confirm(\'%s\')">%s</a>',
            esc_url($delete_url),
            esc_js(__('Are you sure you want to delete this invoice?', 'elitedevs-invoice-generator')),
            __('Delete', 'elitedevs-invoice-generator')
        );


        return sprintf(
            '<strong><a href="%s">%s</a></strong>%s',
            esc_url($view_url),
            esc_html($item->invoice_number),
            $this->row_actions($actions)
        );
    }

    /**
     * Client name column
     */
    public function column_client_name($item)
    {
        return esc_html($item->client_name);
    }

    /**
     * Client email column
     */
    public function column_client_email($item)
    {
        return !empty($item->client_email) ? esc_html($item->client_email) : '—';
    }

    /**
     * Invoice date column
     */
    public function column_invoice_date($item)
    {
        return !empty($item->invoice_date) ? date_i18n(get_option('date_format'), strtotime($item->invoice_date)) : '—';
    }

    /**
     * Due date column
     */
    public function column_due_date($item)
    {
        if (empty($item->due_date)) {
            return '—';
        }

        $due_date = strtotime($item->due_date);
        $formatted_date = date_i18n(get_option('date_format'), $due_date);

        // Check if overdue
        if ($item->status !== 'paid' && $due_date < time()) {
            return sprintf('<span style="color: #dc2626;">%s (Overdue)</span>', $formatted_date);
        }

        return $formatted_date;
    }

    /**
     * Total amount column
     */
    public function column_total_amount($item)
    {
        $currency_symbol = Settings_Helper::get('currency_symbol', '$');
        $currency_position = Settings_Helper::get('currency_position', 'before');

        $formatted = number_format($item->total_amount, 2);

        if ($currency_position === 'before') {
            return $currency_symbol . $formatted;
        } else {
            return $formatted . $currency_symbol;
        }
    }

    /**
     * Status column
     */
    public function column_status($item)
    {
        $statuses = [
            'pending' => ['label' => __('Pending', 'elitedevs-invoice-generator'), 'color' => '#f59e0b'],
            'sent' => ['label' => __('Sent', 'elitedevs-invoice-generator'), 'color' => '#3b82f6'],
            'paid' => ['label' => __('Paid', 'elitedevs-invoice-generator'), 'color' => '#10b981'],
            'cancelled' => ['label' => __('Cancelled', 'elitedevs-invoice-generator'), 'color' => '#ef4444'],
        ];

        $status = $statuses[$item->status] ?? $statuses['pending'];

        return sprintf(
            '<span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background-color: %s; color: white;">%s</span>',
            $status['color'],
            $status['label']
        );
    }

    /**
     * Created at column
     */
    public function column_created_at($item)
    {
        return date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($item->created_at));
    }

    /**
     * Default column
     */
    public function column_default($item, $column_name)
    {
        return isset($item->$column_name) ? esc_html($item->$column_name) : '—';
    }

    /**
     * Display table navigation
     */
    protected function display_tablenav($which)
    {
        ?>
        <div class="tablenav <?php echo esc_attr($which); ?>">
            <?php if ($which === 'top'): ?>
                <div class="alignleft actions">
                    <?php $this->status_filter(); ?>
                    <?php submit_button(__('Filter', 'elitedevs-invoice-generator'), '', 'filter_action', false); ?>
                </div>
            <?php endif; ?>

            <?php
            $this->extra_tablenav($which);
            $this->pagination($which);
            ?>

            <br class="clear" />
        </div>
        <?php
    }

    /**
     * Status filter dropdown
     */
    protected function status_filter()
    {
        $current_status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';

        $statuses = [
            '' => __('All Statuses', 'elitedevs-invoice-generator'),
            'pending' => __('Pending', 'elitedevs-invoice-generator'),
            'sent' => __('Sent', 'elitedevs-invoice-generator'),
            'paid' => __('Paid', 'elitedevs-invoice-generator'),
            'cancelled' => __('Cancelled', 'elitedevs-invoice-generator'),
        ];

        echo '<select name="status" id="status-filter">';
        foreach ($statuses as $value => $label) {
            printf(
                '<option value="%s"%s>%s</option>',
                esc_attr($value),
                selected($current_status, $value, false),
                esc_html($label)
            );
        }
        echo '</select>';
    }

    /**
     * Message when no items found
     */
    public function no_items()
    {
        _e('No invoices found.', 'elitedevs-invoice-generator');
    }
}
