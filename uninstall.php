<?php
/**
 * Uninstall Script
 *
 * This file is executed when the plugin is uninstalled via WordPress admin.
 * It will only delete data if the user has enabled the "Delete Data on Uninstall" setting.
 *
 * @package EliteDevs\InvoiceGenerator
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Load Settings_Helper class
require_once plugin_dir_path(__FILE__) . 'includes/Settings_Helper.php';

use EliteDevs\InvoiceGenerator\Settings_Helper;

// Get the delete data setting
$delete_data = Settings_Helper::get('delete_data_on_uninstall', '0');

// Only proceed with deletion if the setting is enabled
if ($delete_data == '1') {
    global $wpdb;

    // Define table name
    $table_name = $wpdb->prefix . 'elitedevs_invoices';

    // Drop the invoices table
    $wpdb->query("DROP TABLE IF EXISTS {$table_name}");

    // Delete the settings array (single option)
    Settings_Helper::delete_all();

    // Delete any transients
    delete_transient('elitedevs_invoice_admin_notice');

    // For multisite installations, delete options from all sites
    if (is_multisite()) {
        $blog_ids = $wpdb->get_col("SELECT blog_id FROM {$wpdb->blogs}");
        $original_blog_id = get_current_blog_id();

        foreach ($blog_ids as $blog_id) {
            switch_to_blog($blog_id);

            // Drop table for this site
            $table_name = $wpdb->prefix . 'elitedevs_invoices';
            $wpdb->query("DROP TABLE IF EXISTS {$table_name}");

            // Delete settings for this site
            Settings_Helper::delete_all();

            // Delete transients for this site
            delete_transient('elitedevs_invoice_admin_notice');
        }

        switch_to_blog($original_blog_id);
    }

    // Log the uninstallation (optional - for debugging)
    error_log('EliteDevs Invoice Generator: Plugin data successfully removed during uninstallation.');
}
