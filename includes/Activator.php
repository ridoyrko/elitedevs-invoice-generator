<?php
namespace EliteDevs\InvoiceGenerator;

class Activator
{
    public static function activate()
    {
        // Create invoices table
        self::create_invoices_table();

        // Flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Create invoices database table
     */
    private static function create_invoices_table()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'elitedevs_invoices';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            invoice_number varchar(100) NOT NULL,
            client_name varchar(255) NOT NULL,
            client_email varchar(255) DEFAULT NULL,
            client_phone varchar(50) DEFAULT NULL,
            client_address text DEFAULT NULL,
            invoice_date date DEFAULT NULL,
            due_date date DEFAULT NULL,
            items longtext NOT NULL,
            subtotal decimal(10,2) NOT NULL DEFAULT 0.00,
            tax_amount decimal(10,2) NOT NULL DEFAULT 0.00,
            total_amount decimal(10,2) NOT NULL DEFAULT 0.00,
            notes text DEFAULT NULL,
            status varchar(20) DEFAULT 'draft',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY invoice_number (invoice_number),
            KEY client_email (client_email),
            KEY status (status),
            KEY created_at (created_at)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
