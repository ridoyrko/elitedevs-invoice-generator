<?php
namespace EliteDevs\InvoiceGenerator;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Simple PDF Generator using HTML/CSS
 * This version uses browser printing as a reliable fallback
 */
class PDF_Generator
{
    private $data;
    private $company_data;
    private $calculations;

    public function __construct($data, $company_data, $calculations)
    {
        $this->data = $data;
        $this->company_data = $company_data;
        $this->calculations = $calculations;
    }

    /**
     * Generate and output PDF-ready HTML
     */
    public function generate()
    {
        // Generate HTML content
        $html = $this->generate_complete_html();

        // Set headers for HTML download that will auto-print
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

        // Output the HTML
        echo $html;
        exit;
    }

    /**
     * Generate complete HTML document with print styles
     */
    private function generate_complete_html()
    {
        // Get the invoice HTML
        $invoice_html = $this->generate_html();

        // Get styling options
        $accent_color = get_option('elitedevs_invoice_accent_color', '#8b5cf6');
        $primary_color = get_option('elitedevs_invoice_primary_color', '#6366f1');

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #' . esc_html($this->data['invoice_number']) . '</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: white;
        }

        @page {
            size: A4;
            margin: 0;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: ' . $accent_color . ';
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            z-index: 9999;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .print-button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print();">🖨️ Print / Save as PDF</button>
    ' . $invoice_html . '
    <script>
        // Auto-open print dialog after a short delay
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>';

        return $html;
    }

    /**
     * Generate HTML content for PDF
     */
    private function generate_html()
    {
        // Get styling options
        $primary_color = get_option('elitedevs_invoice_primary_color', '#6366f1');
        $accent_color = get_option('elitedevs_invoice_accent_color', '#8b5cf6');
        $heading_color = get_option('elitedevs_invoice_heading_color', '#1f2937');
        $body_color = get_option('elitedevs_invoice_body_color', '#6b7280');
        $heading_font_size = get_option('elitedevs_invoice_heading_font_size', '24');
        $body_font_size = get_option('elitedevs_invoice_body_font_size', '14');
        $logo_width = get_option('elitedevs_invoice_logo_width', '200px');
        $signature_width = get_option('elitedevs_invoice_signature_width', '200px');

        // Currency formatting
        $currency_symbol = $this->company_data['currency_symbol'];
        $currency_position = $this->company_data['currency_position'];

        ob_start();
        include ELITEDEVS_INVOICE_PLUGIN_DIR . 'frontend/views/pdf-template.php';
        return ob_get_clean();
    }

    /**
     * Convert hex color to RGB array
     */
    private function hex_to_rgb($hex)
    {
        $hex = str_replace('#', '', $hex);

        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }

        return array($r, $g, $b);
    }

    /**
     * Format currency
     */
    private function format_currency($amount)
    {
        $formatted = number_format($amount, 2);
        $symbol = $this->company_data['currency_symbol'];
        $position = $this->company_data['currency_position'];

        return $position === 'before' ? $symbol . $formatted : $formatted . $symbol;
    }
}
