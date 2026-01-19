<?php
/**
 * PDF Template - Complete with all custom styles
 * Matches invoice-preview.php structure with invoice.css styles
 */

if (!defined('ABSPATH')) {
    exit;
}

use EliteDevs\InvoiceGenerator\Settings_Helper;

// Helper function for currency formatting
function pdf_format_currency($amount, $symbol, $position)
{
    $formatted = number_format($amount, 2);
    return $position === 'before' ? $symbol . $formatted : $formatted . $symbol;
}

// Get background settings
$invoice_bg_type = Settings_Helper::get('invoice_bg_type', 'color');
$invoice_bg_color = Settings_Helper::get('invoice_bg_color', '#ffffff');
$invoice_bg_image = Settings_Helper::get('invoice_bg_image');
?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        font-size:
            <?php echo is_numeric($body_font_size) ? $body_font_size . 'px' : $body_font_size; ?>
        ;
        color:
            <?php echo $body_color; ?>
        ;
        line-height: 1.4em;
        background: white;
    }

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
        border-radius: 8px;
    }

    .divider {
        height: 1px;
        background-color: rgba(128, 128, 128, 0.5);
    }

    .invoice-document {
        display: table;
        width: 100%;
        min-height: 100vh;
        table-layout: fixed;
    }

    .invoice-header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        padding: 3rem 4rem 1rem;
        border-bottom: 3px solid
            <?php echo $primary_color; ?>
        ;
    }

    .company-logo {
        max-width:
            <?php echo $logo_width; ?>
            !important;
        height: auto;
    }

    .company-name {
        font-size:
            <?php echo is_numeric($heading_font_size) ? $heading_font_size . 'px' : $heading_font_size; ?>
        ;
        font-weight: 700;
        color:
            <?php echo $heading_color; ?>
        ;
    }

    .company-details {
        font-size:
            <?php echo is_numeric($body_font_size) ? $body_font_size . 'px' : $body_font_size; ?>
        ;
        color:
            <?php echo $body_color; ?>
        ;
        line-height: 1.4em;
    }

    .company-details p {
        margin: 0;
    }

    .invoice-meta {
        text-align: right;
    }

    .invoice-title {
        font-size: 30px;
        font-weight: 700;
        color: #adadad;
        margin: 0 0 16px 0;
        letter-spacing: 2px;
    }

    .invoice-details {
        font-size:
            <?php echo is_numeric($body_font_size) ? $body_font_size . 'px' : $body_font_size; ?>
        ;
        color:
            <?php echo $body_color; ?>
        ;
    }

    .invoice-details p {
        margin: 5px 0;
    }

    .invoice-content {
        display: table-row;
        height: 100%;
        padding: 1rem 4rem;
    }

    .invoice-content-inner {
        padding: 1rem 4rem;
    }

    .bill-to-section {
        padding: 12px 20px;
        margin-bottom: 20px;
        border-radius: 8px;
        border: 1px solid rgba(128, 128, 128, 0.5);
        background-color: rgba(128, 128, 128, 0.07);
    }

    .bill-to-section h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .client-details {
        font-size:
            <?php echo is_numeric($body_font_size) ? $body_font_size . 'px' : $body_font_size; ?>
        ;
        line-height: 1.4em;
        color:
            <?php echo $body_color; ?>
        ;
    }

    .client-details p {
        margin: 0;
    }

    .client-name {
        font-size: 16px;
        color:
            <?php echo $heading_color; ?>
        ;
    }

    .items-section {
        margin-bottom: 20px;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .items-table thead {
        background:
            <?php echo $accent_color; ?>
            !important;
        color: white;
    }

    .items-table th {
        padding: 10px 16px;
        text-align: left;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 13px;
    }

    .items-table tbody tr {
        border-bottom: 1px solid #e5e7eb;
    }

    .items-table tbody tr:last-child {
        border-bottom: none;
    }

    .items-table td {
        padding: 10px;
        border: 1px solid rgba(128, 128, 128, 0.5);
    }

    table tbody>tr:nth-child(odd)>td,
    table tbody>tr:nth-child(odd)>th {
        background-color: rgba(128, 128, 128, 0.07);
    }

    .items-table .item-serial {
        width: 5%;
        text-align: center;
        font-weight: 600;
    }

    .items-table .item-description {
        width: 50%;
    }

    .items-table .item-quantity,
    .items-table .item-price,
    .items-table .item-total {
        text-align: right;
        width: 15%;
    }

    .totals-section {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .signature-section {
        display: flex;
        flex-direction: column;
        min-width: 200px;
    }

    .signature-image {
        max-width:
            <?php echo $signature_width; ?>
            !important;
        height: auto;
        margin-bottom: 0;
        align-self: center;
    }

    .signature-line {
        font-size: 13px;
        color: #6b7280;
        margin: 0;
        padding-top: 8px;
        border-top: 1px solid #6b7280;
        display: inline-block;
    }

    .totals-table {
        min-width: 300px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 16px;
        font-size: 15px;
    }

    .total-label {
        color:
            <?php echo $body_color; ?>
        ;
    }

    .total-value {
        font-weight: 600;
        color:
            <?php echo $heading_color; ?>
        ;
    }

    .grand-total {
        background:
            <?php echo $accent_color; ?>
            !important;
        color: white;
        border-radius: 8px;
        margin-top: 8px;
        padding: 10px;
        font-size: 18px;
        font-weight: 700;
    }

    .grand-total .total-label,
    .grand-total .total-value {
        color: white;
    }

    .notes-section {
        margin: 60px 0 20px;
        padding: 12px 20px;
        border-radius: 8px;
        border: 1px solid rgba(128, 128, 128, 0.5);
        background-color: rgba(128, 128, 128, 0.07);
    }

    .notes-section h4 {
        font-size: 16px;
        font-weight: 700;
        color:
            <?php echo $heading_color; ?>
        ;
        margin: 0 0 8px 0;
        text-transform: uppercase;
    }

    .notes-section p {
        font-size: 14px;
        color:
            <?php echo $body_color; ?>
        ;
        line-height: 1.4em;
        margin: 0;
    }

    .invoice-footer {
        display: table-row;
        background-color:
            <?php echo $accent_color; ?>
            !important;
    }

    .invoice-footer>div {
        padding: 16px 3rem;
    }

    .footer-text {
        text-align: center;
        font-size:
            <?php echo is_numeric($body_font_size) ? $body_font_size . 'px' : $body_font_size; ?>
        ;
        color: #fff;
        font-style: italic;
        margin: 0;
    }

    .footer-text p {
        margin: 0;
    }

    @page {
        size: A4;
        margin: 0;
    }

    @media print {

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .invoice-document {
            display: block;
            position: relative;
            min-height: 100vh;
            padding-bottom: 60px;
            /* Space for footer */
        }

        .invoice-content {
            display: block;
            padding: 1rem 4rem;
        }

        .invoice-content-inner {
            padding: 0;
        }

        .invoice-footer {
            display: block;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            background-color:
                <?php echo $accent_color; ?>
                !important;
            z-index: 9999;
        }

        .invoice-footer>div {
            padding: 16px 4rem;
        }

        /* Force background colors to print */
        .items-table thead,
        .grand-total,
        .invoice-footer {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Prevent page breaks inside important sections */
        .invoice-header,
        .bill-to-section,
        .totals-section,
        .notes-section {
            page-break-inside: avoid;
        }

        .items-table tr {
            page-break-inside: avoid;
        }
    }
</style>

<div class="invoice-preview-wrapper">
    <div class="invoice-document">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="company-info">
                <?php if (!empty($this->company_data['company_logo'])): ?>
                    <img src="<?php echo esc_url($this->company_data['company_logo']); ?>"
                        alt="<?php echo esc_attr($this->company_data['company_name']); ?>" class="company-logo">
                <?php endif; ?>
                <h1 class="company-name">
                    <?php echo esc_html($this->company_data['company_name']); ?>
                </h1>
                <div class="company-details">
                    <?php if (!empty($this->company_data['company_address'])): ?>
                        <p>
                            <?php echo nl2br(esc_html($this->company_data['company_address'])); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($this->company_data['company_phone'])): ?>
                        <p>
                            Phone:
                            <?php echo esc_html($this->company_data['company_phone']); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($this->company_data['company_email'])): ?>
                        <p>
                            Email:
                            <?php echo esc_html($this->company_data['company_email']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="invoice-meta">
                <h2 class="invoice-title">
                    INVOICE
                </h2>
                <div class="invoice-details">
                    <p><strong>
                            Invoice #:
                        </strong>
                        <?php echo esc_html($this->data['invoice_number']); ?>
                    </p>
                    <?php if (!empty($this->data['invoice_date'])): ?>
                        <p><strong>
                                Date:
                            </strong>
                            <?php echo esc_html($this->data['invoice_date']); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($this->data['due_date'])): ?>
                        <p><strong>
                                Due Date:
                            </strong>
                            <?php echo esc_html($this->data['due_date']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="invoice-content">
            <div class="invoice-content-inner">
                <!-- Bill To Section -->
                <div class="bill-to-section">
                    <h3>
                        Bill To:
                    </h3>
                    <div class="client-details">
                        <p class="client-name"><strong>
                                <?php echo esc_html($this->data['client_name']); ?>
                            </strong></p>
                        <?php if (!empty($this->data['client_address'])): ?>
                            <p>
                                <?php echo nl2br(esc_html($this->data['client_address'])); ?>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($this->data['client_email'])): ?>
                            <p>
                                Email:
                                <?php echo esc_html($this->data['client_email']); ?>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($this->data['client_phone'])): ?>
                            <p>
                                Phone:
                                <?php echo esc_html($this->data['client_phone']); ?>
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
                                    SL
                                </th>
                                <th class="item-description">
                                    Description
                                </th>
                                <th class="item-quantity">
                                    Quantity
                                </th>
                                <th class="item-price">
                                    Price
                                </th>
                                <th class="item-total">
                                    Total
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $serial = 1;
                            foreach ($this->data['items'] as $item):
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
                                        <?php echo pdf_format_currency($item['price'], $currency_symbol, $currency_position); ?>
                                    </td>
                                    <td class="item-total">
                                        <?php echo pdf_format_currency($item['quantity'] * $item['price'], $currency_symbol, $currency_position); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Totals Section -->
                <div class="totals-section">
                    <?php if (!empty($this->company_data['signature_image'])): ?>
                        <div class="signature-section">
                            <img src="<?php echo esc_url($this->company_data['signature_image']); ?>" alt="Signature"
                                class="signature-image">
                            <p class="signature-line">
                                Authorized Signature
                            </p>
                        </div>
                    <?php endif; ?>
                    <div class="totals-table">
                        <div class="total-row">
                            <span class="total-label">
                                Subtotal:
                            </span>
                            <span class="total-value">
                                <?php echo pdf_format_currency($this->calculations['subtotal'], $currency_symbol, $currency_position); ?>
                            </span>
                        </div>
                        <div class="divider"></div>
                        <?php if ($this->company_data['tax_enabled'] === 'yes'): ?>
                            <div class="total-row">
                                <span class="total-label">
                                    <?php echo esc_html($this->company_data['tax_label']); ?>
                                    (
                                    <?php echo esc_html($this->company_data['tax_rate']); ?>%):
                                </span>
                                <span class="total-value">
                                    <?php echo pdf_format_currency($this->calculations['tax'], $currency_symbol, $currency_position); ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        <div class="total-row grand-total">
                            <span class="total-label">
                                Total:
                            </span>
                            <span class="total-value">
                                <?php echo pdf_format_currency($this->calculations['total'], $currency_symbol, $currency_position); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                <?php if (!empty($this->data['notes'])): ?>
                    <div class="notes-section">
                        <h4>
                            Notes:
                        </h4>
                        <p>
                            <?php echo nl2br(esc_html($this->data['notes'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer Section -->
        <div class="invoice-footer">
            <?php if (!empty($this->company_data['footer_text'])): ?>
                <div class="footer-text">
                    <p>
                        <?php echo nl2br(esc_html($this->company_data['footer_text'])); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>