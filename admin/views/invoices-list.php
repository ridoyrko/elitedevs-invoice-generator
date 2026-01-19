<?php
/**
 * Admin View: Invoices List
 */

if (!defined('ABSPATH')) {
    exit;
}

use EliteDevs\InvoiceGenerator\Admin\Invoices_List_Table;
use EliteDevs\InvoiceGenerator\Invoice_Manager;
use EliteDevs\InvoiceGenerator\Settings_Helper;

// Create an instance of our list table
$invoices_table = new Invoices_List_Table();

// Process bulk actions
$invoices_table->process_bulk_action();

// Prepare items
$invoices_table->prepare_items();

// Get statistics
$invoice_manager = new Invoice_Manager();
$stats = $invoice_manager->get_statistics();

// Display admin notice if any
$admin_notice = get_transient('elitedevs_invoice_admin_notice');
if ($admin_notice) {
    delete_transient('elitedevs_invoice_admin_notice');
    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($admin_notice) . '</p></div>';
}
?>

<div class="wrap">
    <h1 class="wp-heading-inline">
        <?php _e('All Invoices', 'elitedevs-invoice-generator'); ?>
    </h1>
    <a href="<?php echo esc_url(home_url('/?page_id=' . Settings_Helper::get('form_page_id', ''))); ?>"
        class="page-title-action">
        <?php _e('Create New Invoice', 'elitedevs-invoice-generator'); ?>
    </a>
    <hr class="wp-header-end">

    <!-- Statistics Cards -->
    <div class="elitedevs-invoice-stats"
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
        <div class="stat-card"
            style="background: white; padding: 20px; border-left: 4px solid #6366f1; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="font-size: 14px; color: #6b7280; margin-bottom: 8px;">
                <?php _e('Total Invoices', 'elitedevs-invoice-generator'); ?>
            </div>
            <div style="font-size: 32px; font-weight: 700; color: #1f2937;">
                <?php echo number_format($stats['total']); ?>
            </div>
        </div>
        <div class="stat-card"
            style="background: white; padding: 20px; border-left: 4px solid #f59e0b; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="font-size: 14px; color: #6b7280; margin-bottom: 8px;">
                <?php _e('Pending', 'elitedevs-invoice-generator'); ?>
            </div>
            <div style="font-size: 32px; font-weight: 700; color: #1f2937;">
                <?php echo number_format($stats['pending']); ?>
            </div>
        </div>
        <div class="stat-card"
            style="background: white; padding: 20px; border-left: 4px solid #3b82f6; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="font-size: 14px; color: #6b7280; margin-bottom: 8px;">
                <?php _e('Sent', 'elitedevs-invoice-generator'); ?>
            </div>
            <div style="font-size: 32px; font-weight: 700; color: #1f2937;">
                <?php echo number_format($stats['sent']); ?>
            </div>
        </div>
        <div class="stat-card"
            style="background: white; padding: 20px; border-left: 4px solid #10b981; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="font-size: 14px; color: #6b7280; margin-bottom: 8px;">
                <?php _e('Paid', 'elitedevs-invoice-generator'); ?>
            </div>
            <div style="font-size: 32px; font-weight: 700; color: #1f2937;">
                <?php echo number_format($stats['paid']); ?>
            </div>
        </div>
        <div class="stat-card"
            style="background: white; padding: 20px; border-left: 4px solid #10b981; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="font-size: 14px; color: #6b7280; margin-bottom: 8px;">
                <?php _e('Total Revenue', 'elitedevs-invoice-generator'); ?>
            </div>
            <div style="font-size: 32px; font-weight: 700; color: #10b981;">
                <?php
                $currency_symbol = Settings_Helper::get('currency_symbol', '$');
                $currency_position = Settings_Helper::get('currency_position', 'before');
                $formatted = number_format($stats['total_revenue'], 2);
                echo $currency_position === 'before' ? $currency_symbol . $formatted : $formatted . $currency_symbol;
                ?>
            </div>
        </div>
    </div>

    <form method="get">
        <input type="hidden" name="page" value="<?php echo esc_attr($_GET['page']); ?>" />
        <?php
        $invoices_table->search_box(__('Search Invoices', 'elitedevs-invoice-generator'), 'invoice');
        $invoices_table->display();
        ?>
    </form>
</div>

<style>
    .stat-card {
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
    }
</style>