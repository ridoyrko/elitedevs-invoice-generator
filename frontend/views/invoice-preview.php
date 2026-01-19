<?php
if (!defined('ABSPATH')) {
    exit;
}

$currency_symbol = $company_data['currency_symbol'];
$currency_position = $company_data['currency_position'];

// Get styling options
$invoice_bg_type = get_option('elitedevs_invoice_invoice_bg_type', 'color');
$invoice_bg_color = get_option('elitedevs_invoice_invoice_bg_color', '#ffffff');
$invoice_bg_image = get_option('elitedevs_invoice_invoice_bg_image', '');
$logo_width = get_option('elitedevs_invoice_logo_width', '200px');
$signature_width = get_option('elitedevs_invoice_signature_width', '200px');
$primary_color = get_option('elitedevs_invoice_primary_color', '#6366f1');
$accent_color = get_option('elitedevs_invoice_accent_color', '#8b5cf6');
$heading_font_size = get_option('elitedevs_invoice_heading_font_size', '24');
$body_font_size = get_option('elitedevs_invoice_body_font_size', '14');
$heading_color = get_option('elitedevs_invoice_heading_color', '#1f2937');
$body_color = get_option('elitedevs_invoice_body_color', '#6b7280');

function format_currency($amount, $symbol, $position)
{
    $formatted_amount = number_format($amount, 2);
    return $position === 'before' ? $symbol . $formatted_amount : $formatted_amount . $symbol;
}
?>

<style>
    /* Apply custom styling from admin settings */
    .invoice-preview-wrapper {
        <?php if ($invoice_bg_type === 'color'): ?>
            background-color:
                <?php echo esc_attr($invoice_bg_color); ?>
            ;
        <?php else: ?>
            <?php if (!empty($invoice_bg_image)): ?>
                background-image: url('<?php echo esc_url($invoice_bg_image); ?>');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            <?php endif; ?>
        <?php endif; ?>
    }

    .divider {
        height: 1px;
        background-color: rgba(128, 128, 128, 0.5);
    }

    .company-logo {
        max-width:
            <?php echo esc_attr($logo_width); ?>
            !important;
    }

    .signature-image {
        max-width:
            <?php echo esc_attr($signature_width); ?>
            !important;
    }

    .items-table thead {
        background:
            <?php echo esc_attr($accent_color); ?>
        ;
    }

    .grand-total {
        background:
            <?php echo esc_attr($accent_color); ?>
        ;
    }

    .company-name {
        color:
            <?php echo esc_attr($heading_color); ?>
        ;
        font-size:
            <?php echo is_numeric($heading_font_size) ? $heading_font_size . 'px' : esc_attr($heading_font_size); ?>
        ;
    }

    .invoice-document,
    .company-details,
    .client-details,
    .invoice-details {
        font-size:
            <?php echo is_numeric($body_font_size) ? $body_font_size . 'px' : esc_attr($body_font_size); ?>
        ;
        color:
            <?php echo esc_attr($body_color); ?>
        ;
    }

    .item-number,
    .summary-label {
        color:
            <?php echo esc_attr($accent_color); ?>
        ;
    }

    .invoice-footer {
        background-color:
            <?php echo esc_attr($accent_color); ?>
        ;
    }

    .footer-text {
        font-size:
            <?php echo is_numeric($body_font_size) ? $body_font_size . 'px' : esc_attr($body_font_size); ?>
        ;
    }
</style>

<div class="invoice-preview-wrapper">
    <div class="invoice-document">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="company-info">
                <?php if (!empty($company_data['company_logo'])): ?>
                    <img src="<?php echo esc_url($company_data['company_logo']); ?>"
                        alt="<?php echo esc_attr($company_data['company_name']); ?>" class="company-logo">
                <?php endif; ?>
                <h1 class="company-name">
                    <?php echo esc_html($company_data['company_name']); ?>
                </h1>
                <div class="company-details">
                    <?php if (!empty($company_data['company_address'])): ?>
                        <p>
                            <?php echo nl2br(esc_html($company_data['company_address'])); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($company_data['company_phone'])): ?>
                        <p>
                            <?php _e('Phone:', 'elitedevs-invoice-generator'); ?>
                            <?php echo esc_html($company_data['company_phone']); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($company_data['company_email'])): ?>
                        <p>
                            <?php _e('Email:', 'elitedevs-invoice-generator'); ?>
                            <?php echo esc_html($company_data['company_email']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="invoice-meta">
                <h2 class="invoice-title">
                    <?php _e('INVOICE', 'elitedevs-invoice-generator'); ?>
                </h2>
                <div class="invoice-details">
                    <p><strong>
                            <?php _e('Invoice #:', 'elitedevs-invoice-generator'); ?>
                        </strong>
                        <?php echo esc_html($invoice_number); ?>
                    </p>
                    <?php if (!empty($data['invoice_date'])): ?>
                        <p><strong>
                                <?php _e('Date:', 'elitedevs-invoice-generator'); ?>
                            </strong>
                            <?php echo esc_html(date('F j, Y', strtotime($data['invoice_date']))); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($data['due_date'])): ?>
                        <p><strong>
                                <?php _e('Due Date:', 'elitedevs-invoice-generator'); ?>
                            </strong>
                            <?php echo esc_html(date('F j, Y', strtotime($data['due_date']))); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="invoice-content">
            <!-- Bill To Section -->
            <div class="bill-to-section">
                <h3>
                    <?php _e('Bill To:', 'elitedevs-invoice-generator'); ?>
                </h3>
                <div class="client-details">
                    <p class="client-name"><strong>
                            <?php echo esc_html($data['client_name']); ?>
                        </strong></p>
                    <?php if (!empty($data['client_address'])): ?>
                        <p>
                            <?php echo nl2br(esc_html($data['client_address'])); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($data['client_email'])): ?>
                        <p>
                            <?php _e('Email:', 'elitedevs-invoice-generator'); ?>
                            <?php echo esc_html($data['client_email']); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($data['client_phone'])): ?>
                        <p>
                            <?php _e('Phone:', 'elitedevs-invoice-generator'); ?>
                            <?php echo esc_html($data['client_phone']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Items Table -->
            <div class="items-section">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th class="item-serial">
                                <?php _e('SL', 'elitedevs-invoice-generator'); ?>
                            </th>
                            <th class="item-description">
                                <?php _e('Description', 'elitedevs-invoice-generator'); ?>
                            </th>
                            <th class="item-quantity">
                                <?php _e('Quantity', 'elitedevs-invoice-generator'); ?>
                            </th>
                            <th class="item-price">
                                <?php _e('Price', 'elitedevs-invoice-generator'); ?>
                            </th>
                            <th class="item-total">
                                <?php _e('Total', 'elitedevs-invoice-generator'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $serial = 1;
                        foreach ($data['items'] as $item):
                            ?>
                            <tr>
                                <td class="item-serial">
                                    <?php echo $serial++; ?>
                                </td>
                                <td class="item-description">
                                    <?php echo esc_html($item['description']); ?>
                                </td>
                                <td class="item-quantity">
                                    <?php echo esc_html($item['quantity']); ?>
                                </td>
                                <td class="item-price">
                                    <?php echo format_currency($item['price'], $currency_symbol, $currency_position); ?>
                                </td>
                                <td class="item-total">
                                    <?php echo format_currency($item['quantity'] * $item['price'], $currency_symbol, $currency_position); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Totals Section -->
            <div class="totals-section">
                <?php if (!empty($company_data['signature_image'])): ?>
                    <div class="signature-section">
                        <img src="<?php echo esc_url($company_data['signature_image']); ?>"
                            alt="<?php _e('Signature', 'elitedevs-invoice-generator'); ?>" class="signature-image">
                        <p class="signature-line">
                            <?php _e('Authorized Signature', 'elitedevs-invoice-generator'); ?>
                        </p>
                    </div>
                <?php endif; ?>
                <div class="totals-table">
                    <div class="total-row">
                        <span class="total-label">
                            <?php _e('Subtotal:', 'elitedevs-invoice-generator'); ?>
                        </span>
                        <span class="total-value">
                            <?php echo format_currency($calculations['subtotal'], $currency_symbol, $currency_position); ?>
                        </span>
                    </div>
                    <div class="divider"></div>
                    <?php if ($company_data['tax_enabled'] === 'yes'): ?>
                        <div class="total-row">
                            <span class="total-label">
                                <?php echo esc_html($company_data['tax_label']); ?>
                                (
                                <?php echo esc_html($company_data['tax_rate']); ?>%):
                            </span>
                            <span class="total-value">
                                <?php echo format_currency($calculations['tax'], $currency_symbol, $currency_position); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <div class="total-row grand-total">
                        <span class="total-label">
                            <?php _e('Total:', 'elitedevs-invoice-generator'); ?>
                        </span>
                        <span class="total-value">
                            <?php echo format_currency($calculations['total'], $currency_symbol, $currency_position); ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <?php if (!empty($data['notes'])): ?>
                <div class="notes-section">
                    <h4>
                        <?php _e('Notes:', 'elitedevs-invoice-generator'); ?>
                    </h4>
                    <p>
                        <?php echo nl2br(esc_html($data['notes'])); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Footer Section -->
        <div class="invoice-footer">
            <?php if (!empty($company_data['footer_text'])): ?>
                <div class="footer-text">
                    <p>
                        <?php echo nl2br(esc_html($company_data['footer_text'])); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>