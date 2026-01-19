<?php
namespace EliteDevs\InvoiceGenerator;

/**
 * Invoice Manager - Handles all CRUD operations for invoices
 */
class Invoice_Manager
{
    private $table_name;

    public function __construct()
    {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'elitedevs_invoices';
    }

    /**
     * Create a new invoice
     *
     * @param array $data Invoice data
     * @return int|false Invoice ID on success, false on failure
     */
    public function create_invoice($data)
    {
        global $wpdb;

        // Prepare invoice data
        $invoice_data = [
            'invoice_number' => sanitize_text_field($data['invoice_number']),
            'client_name' => sanitize_text_field($data['client_name']),
            'client_email' => sanitize_email($data['client_email'] ?? ''),
            'client_phone' => sanitize_text_field($data['client_phone'] ?? ''),
            'client_address' => sanitize_textarea_field($data['client_address'] ?? ''),
            'invoice_date' => sanitize_text_field($data['invoice_date'] ?? ''),
            'due_date' => sanitize_text_field($data['due_date'] ?? ''),
            'items' => wp_json_encode($data['items']),
            'subtotal' => floatval($data['subtotal'] ?? 0),
            'tax_amount' => floatval($data['tax_amount'] ?? 0),
            'total_amount' => floatval($data['total_amount'] ?? 0),
            'notes' => sanitize_textarea_field($data['notes'] ?? ''),
            'status' => sanitize_text_field($data['status'] ?? 'pending'),
        ];

        $result = $wpdb->insert(
            $this->table_name,
            $invoice_data,
            [
                '%s', // invoice_number
                '%s', // client_name
                '%s', // client_email
                '%s', // client_phone
                '%s', // client_address
                '%s', // invoice_date
                '%s', // due_date
                '%s', // items
                '%f', // subtotal
                '%f', // tax_amount
                '%f', // total_amount
                '%s', // notes
                '%s', // status
            ]
        );

        if ($result) {
            return $wpdb->insert_id;
        }

        return false;
    }

    /**
     * Get invoice by ID
     *
     * @param int $invoice_id Invoice ID
     * @return object|null Invoice object or null
     */
    public function get_invoice($invoice_id)
    {
        global $wpdb;

        $invoice = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$this->table_name} WHERE id = %d",
                $invoice_id
            )
        );

        if ($invoice) {
            // Decode items JSON
            $invoice->items = json_decode($invoice->items, true);
        }

        return $invoice;
    }

    /**
     * Get invoice by invoice number
     *
     * @param string $invoice_number Invoice number
     * @return object|null Invoice object or null
     */
    public function get_invoice_by_number($invoice_number)
    {
        global $wpdb;

        $invoice = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$this->table_name} WHERE invoice_number = %s",
                $invoice_number
            )
        );

        if ($invoice) {
            // Decode items JSON
            $invoice->items = json_decode($invoice->items, true);
        }

        return $invoice;
    }

    /**
     * Update an invoice
     *
     * @param int $invoice_id Invoice ID
     * @param array $data Invoice data (only fields to update)
     * @return bool True on success, false on failure
     */
    public function update_invoice($invoice_id, $data)
    {
        global $wpdb;

        // Build update data array with only provided fields
        $invoice_data = [];
        $formats = [];

        // Map of field names to their sanitization and format
        $field_map = [
            'client_name' => ['sanitize' => 'sanitize_text_field', 'format' => '%s'],
            'client_email' => ['sanitize' => 'sanitize_email', 'format' => '%s'],
            'client_phone' => ['sanitize' => 'sanitize_text_field', 'format' => '%s'],
            'client_address' => ['sanitize' => 'sanitize_textarea_field', 'format' => '%s'],
            'invoice_date' => ['sanitize' => 'sanitize_text_field', 'format' => '%s'],
            'due_date' => ['sanitize' => 'sanitize_text_field', 'format' => '%s'],
            'subtotal' => ['sanitize' => 'floatval', 'format' => '%f'],
            'tax_amount' => ['sanitize' => 'floatval', 'format' => '%f'],
            'total_amount' => ['sanitize' => 'floatval', 'format' => '%f'],
            'notes' => ['sanitize' => 'sanitize_textarea_field', 'format' => '%s'],
            'status' => ['sanitize' => 'sanitize_text_field', 'format' => '%s'],
        ];

        // Process each provided field
        foreach ($field_map as $field => $config) {
            if (isset($data[$field])) {
                $sanitize_func = $config['sanitize'];
                $invoice_data[$field] = $sanitize_func($data[$field]);
                $formats[] = $config['format'];
            }
        }

        // Handle items separately (needs JSON encoding)
        if (isset($data['items'])) {
            $invoice_data['items'] = wp_json_encode($data['items']);
            $formats[] = '%s';
        }

        // If no fields to update, return false
        if (empty($invoice_data)) {
            return false;
        }

        $result = $wpdb->update(
            $this->table_name,
            $invoice_data,
            ['id' => $invoice_id],
            $formats,
            ['%d']
        );

        return $result !== false;
    }

    /**
     * Delete an invoice
     *
     * @param int $invoice_id Invoice ID
     * @return bool True on success, false on failure
     */
    public function delete_invoice($invoice_id)
    {
        global $wpdb;

        $result = $wpdb->delete(
            $this->table_name,
            ['id' => $invoice_id],
            ['%d']
        );

        return $result !== false;
    }

    /**
     * Get all invoices with pagination
     *
     * @param array $args Query arguments
     * @return array Array of invoice objects
     */
    public function get_invoices($args = [])
    {
        global $wpdb;

        $defaults = [
            'per_page' => 20,
            'page' => 1,
            'orderby' => 'created_at',
            'order' => 'DESC',
            'search' => '',
            'status' => '',
        ];

        $args = wp_parse_args($args, $defaults);

        $offset = ($args['page'] - 1) * $args['per_page'];
        $where = '1=1';
        $where_values = [];

        // Search filter
        if (!empty($args['search'])) {
            $where .= " AND (invoice_number LIKE %s OR client_name LIKE %s OR client_email LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }

        // Status filter
        if (!empty($args['status'])) {
            $where .= " AND status = %s";
            $where_values[] = $args['status'];
        }

        // Build query
        $query = "SELECT * FROM {$this->table_name} WHERE {$where} ORDER BY {$args['orderby']} {$args['order']} LIMIT %d OFFSET %d";
        $where_values[] = $args['per_page'];
        $where_values[] = $offset;

        if (!empty($where_values)) {
            $query = $wpdb->prepare($query, $where_values);
        }

        $invoices = $wpdb->get_results($query);

        // Decode items for each invoice
        foreach ($invoices as $invoice) {
            $invoice->items = json_decode($invoice->items, true);
        }

        return $invoices;
    }

    /**
     * Get total count of invoices
     *
     * @param array $args Query arguments
     * @return int Total count
     */
    public function get_total_count($args = [])
    {
        global $wpdb;

        $where = '1=1';
        $where_values = [];

        // Search filter
        if (!empty($args['search'])) {
            $where .= " AND (invoice_number LIKE %s OR client_name LIKE %s OR client_email LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }

        // Status filter
        if (!empty($args['status'])) {
            $where .= " AND status = %s";
            $where_values[] = $args['status'];
        }

        $query = "SELECT COUNT(*) FROM {$this->table_name} WHERE {$where}";

        if (!empty($where_values)) {
            $query = $wpdb->prepare($query, $where_values);
        }

        return (int) $wpdb->get_var($query);
    }

    /**
     * Get invoice statistics
     *
     * @return array Statistics array
     */
    public function get_statistics()
    {
        global $wpdb;

        $stats = [
            'total' => 0,
            'pending' => 0,
            'sent' => 0,
            'paid' => 0,
            'total_revenue' => 0,
        ];

        // Get counts by status
        $results = $wpdb->get_results(
            "SELECT status, COUNT(*) as count, SUM(total_amount) as total
            FROM {$this->table_name}
            GROUP BY status"
        );

        foreach ($results as $row) {
            $stats[$row->status] = (int) $row->count;
            $stats['total'] += (int) $row->count;
            // Calculate revenue from PAID invoices only
            // (Only count confirmed payments, not just sent invoices)
            if ($row->status === 'paid') {
                $stats['total_revenue'] += (float) $row->total;
            }
        }

        return $stats;
    }

    /**
     * Check if invoice number exists
     *
     * @param string $invoice_number Invoice number
     * @param int $exclude_id Invoice ID to exclude from check
     * @return bool True if exists, false otherwise
     */
    public function invoice_number_exists($invoice_number, $exclude_id = 0)
    {
        global $wpdb;

        $query = "SELECT COUNT(*) FROM {$this->table_name} WHERE invoice_number = %s";
        $params = [$invoice_number];

        if ($exclude_id > 0) {
            $query .= " AND id != %d";
            $params[] = $exclude_id;
        }

        $count = $wpdb->get_var($wpdb->prepare($query, $params));

        return $count > 0;
    }
}
