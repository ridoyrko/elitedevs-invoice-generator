<?php
/**
 * Admin View: Edit Invoice
 */

if (!defined('ABSPATH')) {
    exit;
}

use EliteDevs\InvoiceGenerator\Invoice_Manager;
use EliteDevs\InvoiceGenerator\Settings_Helper;

$invoice_id = isset($_GET['invoice_id']) ? intval($_GET['invoice_id']) : 0;

if (!$invoice_id) {
    wp_die(__('Invalid invoice ID', 'elitedevs-invoice-generator'));
}

$invoice_manager = new Invoice_Manager();
$invoice = $invoice_manager->get_invoice($invoice_id);

if (!$invoice) {
    wp_die(__('Invoice not found', 'elitedevs-invoice-generator'));
}

// Handle form submission
if (isset($_POST['update_invoice']) && wp_verify_nonce($_POST['_wpnonce'], 'update_invoice_' . $invoice_id)) {
    $items = [];
    if (isset($_POST['item_description']) && is_array($_POST['item_description'])) {
        foreach ($_POST['item_description'] as $index => $description) {
            if (!empty($description)) {
                $items[] = [
                    'description' => sanitize_text_field($description),
                    'quantity' => floatval($_POST['item_quantity'][$index] ?? 1),
                    'price' => floatval($_POST['item_price'][$index] ?? 0),
                ];
            }
        }
    }

    $data = [
        'client_name' => sanitize_text_field($_POST['client_name']),
        'client_email' => sanitize_email($_POST['client_email']),
        'client_phone' => sanitize_text_field($_POST['client_phone']),
        'client_address' => sanitize_textarea_field($_POST['client_address']),
        'invoice_date' => sanitize_text_field($_POST['invoice_date']),
        'due_date' => sanitize_text_field($_POST['due_date']),
        'items' => $items,
        'subtotal' => floatval($_POST['subtotal']),
        'tax_amount' => floatval($_POST['tax_amount']),
        'total_amount' => floatval($_POST['total_amount']),
        'notes' => sanitize_textarea_field($_POST['notes']),
        'status' => sanitize_text_field($_POST['status']),
    ];

    if ($invoice_manager->update_invoice($invoice_id, $data)) {
        set_transient('elitedevs_invoice_admin_notice', __('Invoice updated successfully.', 'elitedevs-invoice-generator'), 30);
        wp_safe_redirect(admin_url('admin.php?page=elitedevs-invoices&action=view&invoice_id=' . $invoice_id));
        exit;
    } else {
        $error_message = __('Failed to update invoice.', 'elitedevs-invoice-generator');
    }
}

// Get currency settings
$currency_symbol = Settings_Helper::get('currency_symbol', '$');
$currency_position = Settings_Helper::get('currency_position', 'before');
$tax_enabled = Settings_Helper::get('tax_enabled', 'no');
$tax_rate = Settings_Helper::get('tax_rate', '0');
?>

<div class="wrap">
    <h1 class="wp-heading-inline">
        <?php _e('Edit Invoice', 'elitedevs-invoice-generator'); ?>
    </h1>
    <a href="<?php echo esc_url(admin_url('admin.php?page=elitedevs-invoices')); ?>" class="page-title-action">
        <?php _e('← Back to List', 'elitedevs-invoice-generator'); ?>
    </a>
    <hr class="wp-header-end">

    <?php if (isset($error_message)): ?>
        <div class="notice notice-error is-dismissible">
            <p>
                <?php echo esc_html($error_message); ?>
            </p>
        </div>
    <?php endif; ?>

    <form method="post" id="edit-invoice-form" style="background: white; padding: 30px; margin-top: 20px;">
        <?php wp_nonce_field('update_invoice_' . $invoice_id); ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
            <!-- Client Information -->
            <div>
                <h2>
                    <?php _e('Client Information', 'elitedevs-invoice-generator'); ?>
                </h2>

                <p>
                    <label><strong>
                            <?php _e('Client Name', 'elitedevs-invoice-generator'); ?> *
                        </strong></label><br>
                    <input type="text" name="client_name" value="<?php echo esc_attr($invoice->client_name); ?>"
                        required style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label><strong>
                            <?php _e('Client Email', 'elitedevs-invoice-generator'); ?>
                        </strong></label><br>
                    <input type="email" name="client_email" value="<?php echo esc_attr($invoice->client_email); ?>"
                        style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label><strong>
                            <?php _e('Client Phone', 'elitedevs-invoice-generator'); ?>
                        </strong></label><br>
                    <input type="text" name="client_phone" value="<?php echo esc_attr($invoice->client_phone); ?>"
                        style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label><strong>
                            <?php _e('Client Address', 'elitedevs-invoice-generator'); ?>
                        </strong></label><br>
                    <textarea name="client_address" rows="4"
                        style="width: 100%; padding: 8px;"><?php echo esc_textarea($invoice->client_address); ?></textarea>
                </p>
            </div>

            <!-- Invoice Details -->
            <div>
                <h2>
                    <?php _e('Invoice Details', 'elitedevs-invoice-generator'); ?>
                </h2>

                <p>
                    <label><strong>
                            <?php _e('Invoice Number', 'elitedevs-invoice-generator'); ?>
                        </strong></label><br>
                    <input type="text" value="<?php echo esc_attr($invoice->invoice_number); ?>" disabled
                        style="width: 100%; padding: 8px; background: #f0f0f0;">
                    <small>
                        <?php _e('Invoice number cannot be changed', 'elitedevs-invoice-generator'); ?>
                    </small>
                </p>

                <p>
                    <label><strong>
                            <?php _e('Invoice Date', 'elitedevs-invoice-generator'); ?>
                        </strong></label><br>
                    <input type="date" name="invoice_date" value="<?php echo esc_attr($invoice->invoice_date); ?>"
                        style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label><strong>
                            <?php _e('Due Date', 'elitedevs-invoice-generator'); ?>
                        </strong></label><br>
                    <input type="date" name="due_date" value="<?php echo esc_attr($invoice->due_date); ?>"
                        style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label><strong>
                            <?php _e('Status', 'elitedevs-invoice-generator'); ?>
                        </strong></label><br>
                    <select name="status" style="width: 100%; padding: 8px;">
                        <option value="pending" <?php selected($invoice->status, 'pending'); ?>>
                            <?php _e('Pending', 'elitedevs-invoice-generator'); ?>
                        </option>
                        <option value="sent" <?php selected($invoice->status, 'sent'); ?>>
                            <?php _e('Sent', 'elitedevs-invoice-generator'); ?>
                        </option>
                        <option value="paid" <?php selected($invoice->status, 'paid'); ?>>
                            <?php _e('Paid', 'elitedevs-invoice-generator'); ?>
                        </option>
                        <option value="cancelled" <?php selected($invoice->status, 'cancelled'); ?>>
                            <?php _e('Cancelled', 'elitedevs-invoice-generator'); ?>
                        </option>
                    </select>
                </p>
            </div>
        </div>

        <!-- Items Section -->
        <h2>
            <?php _e('Invoice Items', 'elitedevs-invoice-generator'); ?>
        </h2>
        <div id="invoice-items">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #f0f0f0;">
                        <th style="padding: 10px; text-align: left; width: 40%;">
                            <?php _e('Description', 'elitedevs-invoice-generator'); ?>
                        </th>
                        <th style="padding: 10px; text-align: right; width: 15%;">
                            <?php _e('Quantity', 'elitedevs-invoice-generator'); ?>
                        </th>
                        <th style="padding: 10px; text-align: right; width: 20%;">
                            <?php _e('Price', 'elitedevs-invoice-generator'); ?>
                        </th>
                        <th style="padding: 10px; text-align: right; width: 20%;">
                            <?php _e('Total', 'elitedevs-invoice-generator'); ?>
                        </th>
                        <th style="padding: 10px; width: 5%;"></th>
                    </tr>
                </thead>
                <tbody id="items-container">
                    <?php foreach ($invoice->items as $index => $item): ?>
                        <tr class="invoice-item">
                            <td style="padding: 10px;">
                                <input type="text" name="item_description[]"
                                    value="<?php echo esc_attr($item['description']); ?>" required
                                    style="width: 100%; padding: 6px;">
                            </td>
                            <td style="padding: 10px;">
                                <input type="number" name="item_quantity[]"
                                    value="<?php echo esc_attr($item['quantity']); ?>" min="1" step="0.01" required
                                    class="item-quantity" style="width: 100%; padding: 6px; text-align: right;">
                            </td>
                            <td style="padding: 10px;">
                                <input type="number" name="item_price[]" value="<?php echo esc_attr($item['price']); ?>"
                                    min="0" step="0.01" required class="item-price"
                                    style="width: 100%; padding: 6px; text-align: right;">
                            </td>
                            <td style="padding: 10px; text-align: right;">
                                <span class="item-total">
                                    <?php echo number_format($item['quantity'] * $item['price'], 2); ?>
                                </span>
                            </td>
                            <td style="padding: 10px; text-align: center;">
                                <button type="button" class="button remove-item" style="color: #dc2626;">×</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="button" id="add-item" class="button">
                <?php _e('+ Add Item', 'elitedevs-invoice-generator'); ?>
            </button>
        </div>

        <!-- Totals -->
        <div style="margin-top: 30px; display: flex; justify-content: flex-end;">
            <div style="min-width: 300px;">
                <div style="display: flex; justify-content: space-between; padding: 10px 0;">
                    <strong>
                        <?php _e('Subtotal:', 'elitedevs-invoice-generator'); ?>
                    </strong>
                    <span id="display-subtotal">
                        <?php echo number_format($invoice->subtotal, 2); ?>
                    </span>
                </div>
                <?php if ($tax_enabled === 'yes'): ?>
                    <div style="display: flex; justify-content: space-between; padding: 10px 0;">
                        <strong>
                            <?php _e('Tax:', 'elitedevs-invoice-generator'); ?> (
                            <?php echo esc_html($tax_rate); ?>%)
                        </strong>
                        <span id="display-tax">
                            <?php echo number_format($invoice->tax_amount, 2); ?>
                        </span>
                    </div>
                <?php endif; ?>
                <div
                    style="display: flex; justify-content: space-between; padding: 10px 0; border-top: 2px solid #000; font-size: 18px; font-weight: bold;">
                    <span>
                        <?php _e('Total:', 'elitedevs-invoice-generator'); ?>
                    </span>
                    <span id="display-total">
                        <?php echo number_format($invoice->total_amount, 2); ?>
                    </span>
                </div>
            </div>
        </div>

        <input type="hidden" name="subtotal" id="subtotal" value="<?php echo esc_attr($invoice->subtotal); ?>">
        <input type="hidden" name="tax_amount" id="tax_amount" value="<?php echo esc_attr($invoice->tax_amount); ?>">
        <input type="hidden" name="total_amount" id="total_amount"
            value="<?php echo esc_attr($invoice->total_amount); ?>">

        <!-- Notes -->
        <div style="margin-top: 30px;">
            <h2>
                <?php _e('Notes', 'elitedevs-invoice-generator'); ?>
            </h2>
            <textarea name="notes" rows="4"
                style="width: 100%; padding: 8px;"><?php echo esc_textarea($invoice->notes); ?></textarea>
        </div>

        <p style="margin-top: 30px;">
            <button type="submit" name="update_invoice" class="button button-primary button-large">
                <?php _e('Update Invoice', 'elitedevs-invoice-generator'); ?>
            </button>
            <a href="<?php echo esc_url(admin_url('admin.php?page=elitedevs-invoices&action=view&invoice_id=' . $invoice_id)); ?>"
                class="button button-large">
                <?php _e('Cancel', 'elitedevs-invoice-generator'); ?>
            </a>
        </p>
    </form>
</div>

<script>
    jQuery(document).ready(function ($) {
        const taxEnabled = <?php echo $tax_enabled === 'yes' ? 'true' : 'false'; ?>;
        const taxRate = <?php echo floatval($tax_rate); ?>;

        // Calculate totals
        function calculateTotals() {
            let subtotal = 0;

            $('.invoice-item').each(function () {
                const quantity = parseFloat($(this).find('.item-quantity').val()) || 0;
                const price = parseFloat($(this).find('.item-price').val()) || 0;
                const total = quantity * price;

                $(this).find('.item-total').text(total.toFixed(2));
                subtotal += total;
            });

            const tax = taxEnabled ? (subtotal * taxRate / 100) : 0;
            const total = subtotal + tax;

            $('#display-subtotal').text(subtotal.toFixed(2));
            $('#display-tax').text(tax.toFixed(2));
            $('#display-total').text(total.toFixed(2));

            $('#subtotal').val(subtotal.toFixed(2));
            $('#tax_amount').val(tax.toFixed(2));
            $('#total_amount').val(total.toFixed(2));
        }

        // Add item
        $('#add-item').on('click', function () {
            const newRow = `
            <tr class="invoice-item">
                <td style="padding: 10px;">
                    <input type="text" name="item_description[]" required style="width: 100%; padding: 6px;">
                </td>
                <td style="padding: 10px;">
                    <input type="number" name="item_quantity[]" value="1" min="1" step="0.01" required class="item-quantity" style="width: 100%; padding: 6px; text-align: right;">
                </td>
                <td style="padding: 10px;">
                    <input type="number" name="item_price[]" value="0" min="0" step="0.01" required class="item-price" style="width: 100%; padding: 6px; text-align: right;">
                </td>
                <td style="padding: 10px; text-align: right;">
                    <span class="item-total">0.00</span>
                </td>
                <td style="padding: 10px; text-align: center;">
                    <button type="button" class="button remove-item" style="color: #dc2626;">×</button>
                </td>
            </tr>
        `;
            $('#items-container').append(newRow);
        });

        // Remove item
        $(document).on('click', '.remove-item', function () {
            if ($('.invoice-item').length > 1) {
                $(this).closest('tr').remove();
                calculateTotals();
            } else {
                alert('<?php _e('At least one item is required', 'elitedevs-invoice-generator'); ?>');
            }
        });

        // Recalculate on input change
        $(document).on('input', '.item-quantity, .item-price', function () {
            calculateTotals();
        });

        // Initial calculation
        calculateTotals();
    });
</script>