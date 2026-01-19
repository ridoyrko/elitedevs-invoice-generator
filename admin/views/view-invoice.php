<?php
/**
 * Admin View: View Invoice
 */

if (!defined('ABSPATH')) {
    exit;
}

use EliteDevs\InvoiceGenerator\Invoice_Manager;

$invoice_id = isset($_GET['invoice_id']) ? intval($_GET['invoice_id']) : 0;

if (!$invoice_id) {
    wp_die(__('Invalid invoice ID', 'elitedevs-invoice-generator'));
}

$invoice_manager = new Invoice_Manager();
$invoice = $invoice_manager->get_invoice($invoice_id);

if (!$invoice) {
    wp_die(__('Invoice not found', 'elitedevs-invoice-generator'));
}

// Get company data
$company_data = [
    'company_name' => get_option('elitedevs_invoice_company_name', ''),
    'company_address' => get_option('elitedevs_invoice_company_address', ''),
    'company_phone' => get_option('elitedevs_invoice_company_phone', ''),
    'company_email' => get_option('elitedevs_invoice_company_email', ''),
    'company_logo' => get_option('elitedevs_invoice_company_logo', ''),
    'signature_image' => get_option('elitedevs_invoice_signature_image', ''),
    'footer_text' => get_option('elitedevs_invoice_default_footer_text', ''),
];

// Get styling options
$currency_symbol = get_option('elitedevs_invoice_currency_symbol', '$');
$currency_position = get_option('elitedevs_invoice_currency_position', 'before');

function format_currency_view($amount, $symbol, $position)
{
    $formatted = number_format($amount, 2);
    return $position === 'before' ? $symbol . $formatted : $formatted . $symbol;
}

$pdf_url = add_query_arg([
    'action' => 'download_pdf',
    'invoice_id' => $invoice->id,
    'nonce' => wp_create_nonce('download_pdf_' . $invoice->id),
], admin_url('admin.php?page=elitedevs-invoices'));

$edit_url = add_query_arg([
    'action' => 'edit',
    'invoice_id' => $invoice->id,
], admin_url('admin.php?page=elitedevs-invoices'));
?>

<div class="wrap">
    <h1 class="wp-heading-inline">
        <?php _e('View Invoice', 'elitedevs-invoice-generator'); ?>
    </h1>
    <a href="<?php echo esc_url(admin_url('admin.php?page=elitedevs-invoices')); ?>" class="page-title-action">
        <?php _e('← Back to List', 'elitedevs-invoice-generator'); ?>
    </a>
    <a href="<?php echo esc_url($edit_url); ?>" class="page-title-action">
        <?php _e('Edit Invoice', 'elitedevs-invoice-generator'); ?>
    </a>
    <a href="<?php echo esc_url($pdf_url); ?>" class="page-title-action" target="_blank">
        <?php _e('Download PDF', 'elitedevs-invoice-generator'); ?>
    </a>
    <hr class="wp-header-end">

    <div style="background: white; padding: 40px; margin-top: 20px; border: 1px solid #ddd;">
        <!-- Invoice Header -->
        <div
            style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 3px solid #6366f1;">
            <div>
                <?php if (!empty($company_data['company_logo'])): ?>
                    <img src="<?php echo esc_url($company_data['company_logo']); ?>" alt="Logo"
                        style="max-width: 200px; margin-bottom: 20px;">
                <?php endif; ?>
                <h2 style="margin: 0 0 10px 0;">
                    <?php echo esc_html($company_data['company_name']); ?>
                </h2>
                <div style="color: #6b7280; line-height: 1.6;">
                    <?php if (!empty($company_data['company_address'])): ?>
                        <p style="margin: 4px 0;">
                            <?php echo nl2br(esc_html($company_data['company_address'])); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($company_data['company_phone'])): ?>
                        <p style="margin: 4px 0;">Phone:
                            <?php echo esc_html($company_data['company_phone']); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($company_data['company_email'])): ?>
                        <p style="margin: 4px 0;">Email:
                            <?php echo esc_html($company_data['company_email']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <div style="text-align: right;">
                <h1 style="color: #adadad; font-size: 36px; margin: 0 0 20px 0; letter-spacing: 2px;">INVOICE</h1>
                <div style="color: #6b7280;">
                    <p style="margin: 6px 0;"><strong>Invoice #:</strong>
                        <?php echo esc_html($invoice->invoice_number); ?>
                    </p>
                    <?php if (!empty($invoice->invoice_date)): ?>
                        <p style="margin: 6px 0;"><strong>Date:</strong>
                            <?php echo date_i18n(get_option('date_format'), strtotime($invoice->invoice_date)); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($invoice->due_date)): ?>
                        <p style="margin: 6px 0;"><strong>Due Date:</strong>
                            <?php echo date_i18n(get_option('date_format'), strtotime($invoice->due_date)); ?>
                        </p>
                    <?php endif; ?>
                    <p style="margin: 6px 0;">
                        <strong>Status:</strong>
                        <?php
                        $statuses = [
                            'pending' => ['label' => __('Pending', 'elitedevs-invoice-generator'), 'color' => '#f59e0b'],
                            'sent' => ['label' => __('Sent', 'elitedevs-invoice-generator'), 'color' => '#3b82f6'],
                            'paid' => ['label' => __('Paid', 'elitedevs-invoice-generator'), 'color' => '#10b981'],
                            'cancelled' => ['label' => __('Cancelled', 'elitedevs-invoice-generator'), 'color' => '#ef4444'],
                        ];
                        $status = $statuses[$invoice->status] ?? $statuses['pending'];
                        ?>
                        <span
                            style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background-color: <?php echo $status['color']; ?>; color: white;">
                            <?php echo $status['label']; ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Bill To Section -->
        <div style="background: #f9fafb; padding: 20px; margin-bottom: 30px; border-radius: 8px;">
            <h3 style="margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 1px;">Bill To:</h3>
            <p style="margin: 4px 0; font-weight: 600;">
                <?php echo esc_html($invoice->client_name); ?>
            </p>
            <?php if (!empty($invoice->client_address)): ?>
                <p style="margin: 4px 0; color: #6b7280;">
                    <?php echo nl2br(esc_html($invoice->client_address)); ?>
                </p>
            <?php endif; ?>
            <?php if (!empty($invoice->client_email)): ?>
                <p style="margin: 4px 0; color: #6b7280;">Email:
                    <?php echo esc_html($invoice->client_email); ?>
                </p>
            <?php endif; ?>
            <?php if (!empty($invoice->client_phone)): ?>
                <p style="margin: 4px 0; color: #6b7280;">Phone:
                    <?php echo esc_html($invoice->client_phone); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Items Table -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
            <thead>
                <tr style="background: #8b5cf6; color: white;">
                    <th style="padding: 12px; text-align: left; font-size: 13px; text-transform: uppercase;">SL</th>
                    <th style="padding: 12px; text-align: left; font-size: 13px; text-transform: uppercase;">Description
                    </th>
                    <th style="padding: 12px; text-align: right; font-size: 13px; text-transform: uppercase;">Quantity
                    </th>
                    <th style="padding: 12px; text-align: right; font-size: 13px; text-transform: uppercase;">Price</th>
                    <th style="padding: 12px; text-align: right; font-size: 13px; text-transform: uppercase;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $serial = 1;
                foreach ($invoice->items as $item):
                    ?>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 12px; text-align: center; font-weight: 600;">
                            <?php echo $serial++; ?>
                        </td>
                        <td style="padding: 12px;">
                            <?php echo esc_html($item['description']); ?>
                        </td>
                        <td style="padding: 12px; text-align: right;">
                            <?php echo esc_html($item['quantity']); ?>
                        </td>
                        <td style="padding: 12px; text-align: right;">
                            <?php echo format_currency_view($item['price'], $currency_symbol, $currency_position); ?>
                        </td>
                        <td style="padding: 12px; text-align: right;">
                            <?php echo format_currency_view($item['quantity'] * $item['price'], $currency_symbol, $currency_position); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 30px;">
            <div style="min-width: 300px;">
                <div style="display: flex; justify-content: space-between; padding: 12px 16px; font-size: 15px;">
                    <span>Subtotal:</span>
                    <span style="font-weight: 600;">
                        <?php echo format_currency_view($invoice->subtotal, $currency_symbol, $currency_position); ?>
                    </span>
                </div>
                <?php if ($invoice->tax_amount > 0): ?>
                    <div style="display: flex; justify-content: space-between; padding: 12px 16px; font-size: 15px;">
                        <span>Tax:</span>
                        <span style="font-weight: 600;">
                            <?php echo format_currency_view($invoice->tax_amount, $currency_symbol, $currency_position); ?>
                        </span>
                    </div>
                <?php endif; ?>
                <div
                    style="display: flex; justify-content: space-between; padding: 12px 16px; background: #8b5cf6; color: white; border-radius: 8px; margin-top: 8px; font-size: 18px; font-weight: 700;">
                    <span>Total:</span>
                    <span>
                        <?php echo format_currency_view($invoice->total_amount, $currency_symbol, $currency_position); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <?php if (!empty($invoice->notes)): ?>
            <div style="background: #f9fafb; padding: 20px; border-radius: 8px;">
                <h4 style="margin: 0 0 10px 0; text-transform: uppercase;">Notes:</h4>
                <p style="margin: 0; color: #6b7280; line-height: 1.6;">
                    <?php echo nl2br(esc_html($invoice->notes)); ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>