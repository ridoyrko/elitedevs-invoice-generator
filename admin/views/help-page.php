<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap elitedevs-invoice-help">
    <h1>
        <?php _e('How to Use Invoice Generator', 'elitedevs-invoice-generator'); ?>
    </h1>

    <div class="elitedevs-help-content">
        <div class="help-section">
            <h2>
                <?php _e('Getting Started', 'elitedevs-invoice-generator'); ?>
            </h2>
            <ol>
                <li>
                    <?php _e('Configure your company information in the Settings page', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Upload your company logo and signature', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Set up invoice numbering preferences', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Add the invoice form to any page using the shortcode', 'elitedevs-invoice-generator'); ?>
                </li>
            </ol>
        </div>

        <div class="help-section">
            <h2>
                <?php _e('Using the Shortcode', 'elitedevs-invoice-generator'); ?>
            </h2>
            <p>
                <?php _e('To display the invoice form on any page or post, use the following shortcode:', 'elitedevs-invoice-generator'); ?>
            </p>
            <div class="shortcode-box">
                <code>[elitedevs_invoice_form]</code>
                <button class="button copy-shortcode" data-clipboard-text="[elitedevs_invoice_form]">
                    <?php _e('Copy', 'elitedevs-invoice-generator'); ?>
                </button>
            </div>
        </div>

        <div class="help-section">
            <h2>
                <?php _e('Creating an Invoice', 'elitedevs-invoice-generator'); ?>
            </h2>
            <ol>
                <li>
                    <?php _e('Navigate to the page with the invoice form', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Fill in the client information (name, address, email, phone)', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Add products/services using the "Add Item" button', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('For each item, enter the description, quantity, and price', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('The subtotal and total will be calculated automatically', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Click "Generate Invoice" to preview your invoice', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Download the invoice as PDF using the "Download PDF" button', 'elitedevs-invoice-generator'); ?>
                </li>
            </ol>
        </div>

        <div class="help-section">
            <h2>
                <?php _e('Invoice Features', 'elitedevs-invoice-generator'); ?>
            </h2>
            <ul>
                <li><strong>
                        <?php _e('Auto Invoice Numbering:', 'elitedevs-invoice-generator'); ?>
                    </strong>
                    <?php _e('Automatically generates sequential invoice numbers', 'elitedevs-invoice-generator'); ?>
                </li>
                <li><strong>
                        <?php _e('Dynamic Calculations:', 'elitedevs-invoice-generator'); ?>
                    </strong>
                    <?php _e('Automatically calculates subtotals, tax, and total amounts', 'elitedevs-invoice-generator'); ?>
                </li>
                <li><strong>
                        <?php _e('Repeater Fields:', 'elitedevs-invoice-generator'); ?>
                    </strong>
                    <?php _e('Add unlimited products/services to each invoice', 'elitedevs-invoice-generator'); ?>
                </li>
                <li><strong>
                        <?php _e('PDF Export:', 'elitedevs-invoice-generator'); ?>
                    </strong>
                    <?php _e('Download professional PDF invoices', 'elitedevs-invoice-generator'); ?>
                </li>
                <li><strong>
                        <?php _e('Custom Branding:', 'elitedevs-invoice-generator'); ?>
                    </strong>
                    <?php _e('Add your logo and signature to invoices', 'elitedevs-invoice-generator'); ?>
                </li>
                <li><strong>
                        <?php _e('Tax Support:', 'elitedevs-invoice-generator'); ?>
                    </strong>
                    <?php _e('Optional tax calculation with customizable rates', 'elitedevs-invoice-generator'); ?>
                </li>
            </ul>
        </div>

        <div class="help-section">
            <h2>
                <?php _e('Tips & Best Practices', 'elitedevs-invoice-generator'); ?>
            </h2>
            <ul>
                <li>
                    <?php _e('Use high-quality images for your logo (recommended: 300x100px)', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Keep your company information up to date', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Use descriptive product/service names for clarity', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Review the invoice preview before downloading', 'elitedevs-invoice-generator'); ?>
                </li>
                <li>
                    <?php _e('Save a copy of generated invoices for your records', 'elitedevs-invoice-generator'); ?>
                </li>
            </ul>
        </div>

        <div class="help-section">
            <h2>
                <?php _e('Need Help?', 'elitedevs-invoice-generator'); ?>
            </h2>
            <p>
                <?php _e('If you encounter any issues or have questions, please contact our support team.', 'elitedevs-invoice-generator'); ?>
            </p>
        </div>
    </div>
</div>