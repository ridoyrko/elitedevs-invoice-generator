<?php
if (!defined('ABSPATH')) {
    exit;
}

use EliteDevs\InvoiceGenerator\Settings_Helper;

// Get current settings from single array
$company_name = Settings_Helper::get('company_name');
$company_address = Settings_Helper::get('company_address');
$company_phone = Settings_Helper::get('company_phone');
$company_email = Settings_Helper::get('company_email');
$company_logo = Settings_Helper::get('company_logo');
$auto_invoice_number = Settings_Helper::get('auto_invoice_number', 'yes');
$invoice_prefix = Settings_Helper::get('invoice_prefix', 'INV-');
$invoice_start_number = Settings_Helper::get('invoice_start_number', '1000');
$current_invoice_number = Settings_Helper::get('current_invoice_number', '1000');
$auto_add_date = Settings_Helper::get('auto_add_date', 'yes');
$default_footer_text = Settings_Helper::get('default_footer_text', 'Thank you for your business!');
$signature_image = Settings_Helper::get('signature_image');
$currency_symbol = Settings_Helper::get('currency_symbol', '$');
$currency_position = Settings_Helper::get('currency_position', 'before');
$tax_enabled = Settings_Helper::get('tax_enabled', 'no');
$tax_label = Settings_Helper::get('tax_label', 'Tax');
$tax_rate = Settings_Helper::get('tax_rate', '0');

// Styling options
$invoice_bg_type = Settings_Helper::get('invoice_bg_type', 'color');
$invoice_bg_color = Settings_Helper::get('invoice_bg_color', '#ffffff');
$invoice_bg_image = Settings_Helper::get('invoice_bg_image');
$logo_width = Settings_Helper::get('logo_width', '200');
$signature_width = Settings_Helper::get('signature_width', '200');
$primary_color = Settings_Helper::get('primary_color', '#6366f1');
$accent_color = Settings_Helper::get('accent_color', '#8b5cf6');
$heading_font_size = Settings_Helper::get('heading_font_size', '24');
$body_font_size = Settings_Helper::get('body_font_size', '14');
$heading_color = Settings_Helper::get('heading_color', '#1f2937');
$body_color = Settings_Helper::get('body_color', '#6b7280');

// Advanced Settings
$delete_data_on_uninstall = Settings_Helper::get('delete_data_on_uninstall', '0');
?>

<div class="wrap elitedevs-invoice-settings">
    <h1><?php _e('Invoice Generator Settings', 'elitedevs-invoice-generator'); ?></h1>

    <?php if (isset($_GET['settings-updated'])): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Settings saved successfully!', 'elitedevs-invoice-generator'); ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
        <input type="hidden" name="action" value="elitedevs_save_invoice_settings">
        <?php wp_nonce_field('elitedevs_invoice_settings_nonce'); ?>

        <div class="elitedevs-settings-tabs">
            <nav class="nav-tab-wrapper">
                <a href="#company-info" class="nav-tab nav-tab-active"><?php _e('Company Information', 'elitedevs-invoice-generator'); ?></a>
                <a href="#invoice-settings" class="nav-tab"><?php _e('Invoice Settings', 'elitedevs-invoice-generator'); ?></a>
                <a href="#branding" class="nav-tab"><?php _e('Branding', 'elitedevs-invoice-generator'); ?></a>
                <a href="#invoice-styling" class="nav-tab"><?php _e('Invoice Styling', 'elitedevs-invoice-generator'); ?></a>
                <a href="#currency-tax" class="nav-tab"><?php _e('Currency & Tax', 'elitedevs-invoice-generator'); ?></a>
                <a href="#advanced" class="nav-tab"><?php _e('Advanced', 'elitedevs-invoice-generator'); ?></a>
            </nav>

            <!-- Company Information Tab -->
            <div id="company-info" class="tab-content active">
                <h2><?php _e('Company Information', 'elitedevs-invoice-generator'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="company_name"><?php _e('Company Name', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                   id="company_name"
                                   name="elitedevs_invoice_company_name"
                                   value="<?php echo esc_attr($company_name); ?>"
                                   class="regular-text">
                            <p class="description"><?php _e('Your company or business name', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="company_address"><?php _e('Company Address', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <textarea id="company_address"
                                      name="elitedevs_invoice_company_address"
                                      rows="4"
                                      class="large-text"><?php echo esc_textarea($company_address); ?></textarea>
                            <p class="description"><?php _e('Full business address', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="company_phone"><?php _e('Phone Number', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="tel" id="company_phone" name="elitedevs_invoice_company_phone" class="elitedevs-admin-phone-input regular-text" value="<?php echo esc_attr($company_phone); ?>">
                            <p class="description"><?php _e('Enter company phone number with country code', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="company_email"><?php _e('Email Address', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="email"
                                   id="company_email"
                                   name="elitedevs_invoice_company_email"
                                   value="<?php echo esc_attr($company_email); ?>"
                                   class="regular-text">
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Invoice Settings Tab -->
            <div id="invoice-settings" class="tab-content">
                <h2><?php _e('Invoice Settings', 'elitedevs-invoice-generator'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="auto_invoice_number"><?php _e('Auto Generate Invoice Number', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" id="auto_invoice_number" name="elitedevs_invoice_auto_invoice_number" value="yes" <?php checked($auto_invoice_number, 'yes'); ?>>
                                <?php _e('Automatically generate sequential invoice numbers', 'elitedevs-invoice-generator'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="invoice_prefix"><?php _e('Invoice Number Prefix', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                   id="invoice_prefix"
                                   name="elitedevs_invoice_invoice_prefix"
                                   value="<?php echo esc_attr($invoice_prefix); ?>"
                                   class="small-text">
                            <p class="description"><?php _e('Prefix for invoice numbers (e.g., INV-, #)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="invoice_start_number"><?php _e('Starting Invoice Number', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="number"
                                   id="invoice_start_number"
                                   name="elitedevs_invoice_invoice_start_number"
                                   value="<?php echo esc_attr($invoice_start_number); ?>"
                                   class="small-text"
                                   min="1">
                            <p class="description"><?php _e('The number to start counting from', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="current_invoice_number"><?php _e('Current Invoice Number', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="number"
                                   id="current_invoice_number"
                                   name="elitedevs_invoice_current_invoice_number"
                                   value="<?php echo esc_attr($current_invoice_number); ?>"
                                   class="small-text"
                                   min="1">
                            <p class="description"><?php _e('Next invoice will use this number', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="auto_add_date"><?php _e('Auto Add Current Date', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" id="auto_add_date" name="elitedevs_invoice_auto_add_date" value="yes" <?php checked($auto_add_date, 'yes'); ?>>
                                <?php _e('Automatically add current date to invoices', 'elitedevs-invoice-generator'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="default_footer_text"><?php _e('Default Footer Text', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <textarea id="default_footer_text"
                                      name="elitedevs_invoice_default_footer_text"
                                      rows="3"
                                      class="large-text"><?php echo esc_textarea($default_footer_text); ?></textarea>
                            <p class="description"><?php _e('Text to appear at the bottom of invoices', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Branding Tab -->
            <div id="branding" class="tab-content">
                <h2><?php _e('Branding', 'elitedevs-invoice-generator'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="company_logo"><?php _e('Company Logo', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <div class="elitedevs-image-upload">
                                <input type="hidden"
                                       id="company_logo"
                                       name="elitedevs_invoice_company_logo"
                                       value="<?php echo esc_attr($company_logo); ?>">
                                <button type="button" class="button elitedevs-upload-btn" data-target="company_logo">
                                    <?php _e('Upload Logo', 'elitedevs-invoice-generator'); ?>
                                </button>
                                <button type="button" class="button elitedevs-remove-btn" data-target="company_logo" style="<?php echo empty($company_logo) ? 'display:none;' : ''; ?>">
                                    <?php _e('Remove', 'elitedevs-invoice-generator'); ?>
                                </button>
                                <div class="elitedevs-image-preview" id="company_logo_preview">
                                    <?php if ($company_logo): ?>
                                        <img src="<?php echo esc_url($company_logo); ?>" alt="Company Logo" style="max-width: 200px; height: auto;">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <p class="description"><?php _e('Upload your company logo (recommended size: 300x100px)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="signature_image"><?php _e('Signature', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <div class="elitedevs-image-upload">
                                <input type="hidden"
                                       id="signature_image"
                                       name="elitedevs_invoice_signature_image"
                                       value="<?php echo esc_attr($signature_image); ?>">
                                <button type="button" class="button elitedevs-upload-btn" data-target="signature_image">
                                    <?php _e('Upload Signature', 'elitedevs-invoice-generator'); ?>
                                </button>
                                <button type="button" class="button elitedevs-remove-btn" data-target="signature_image" style="<?php echo empty($signature_image) ? 'display:none;' : ''; ?>">
                                    <?php _e('Remove', 'elitedevs-invoice-generator'); ?>
                                </button>
                                <div class="elitedevs-image-preview" id="signature_image_preview">
                                    <?php if ($signature_image): ?>
                                        <img src="<?php echo esc_url($signature_image); ?>" alt="Signature" style="max-width: 200px; height: auto;">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <p class="description"><?php _e('Upload your signature image', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="logo_width"><?php _e('Logo Width', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                id="logo_width"
                                name="elitedevs_invoice_logo_width"
                                value="<?php echo esc_attr($logo_width); ?>"
                                class="regular-text"
                                placeholder="200px">
                            <p class="description"><?php _e('Max width (e.g., 200px, 15rem, 50%)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="signature_width"><?php _e('Signature Width', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                id="signature_width"
                                name="elitedevs_invoice_signature_width"
                                value="<?php echo esc_attr($signature_width); ?>"
                                class="regular-text"
                                placeholder="200px">
                            <p class="description"><?php _e('Max width (e.g., 200px, 12rem, 40%)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Invoice Styling Tab -->
            <div id="invoice-styling" class="tab-content">
                <h2><?php _e('Invoice Styling', 'elitedevs-invoice-generator'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="invoice_bg_type"><?php _e('Invoice Background', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="radio"
                                       name="elitedevs_invoice_invoice_bg_type"
                                       value="color"
                                       <?php checked($invoice_bg_type, 'color'); ?>
                                       class="invoice-bg-type-radio">
                                <?php _e('Solid Color', 'elitedevs-invoice-generator'); ?>
                            </label>
                            <br>
                            <label>
                                <input type="radio"
                                       name="elitedevs_invoice_invoice_bg_type"
                                       value="image"
                                       <?php checked($invoice_bg_type, 'image'); ?>
                                       class="invoice-bg-type-radio">
                                <?php _e('Background Image', 'elitedevs-invoice-generator'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr class="bg-color-field" style="<?php echo $invoice_bg_type === 'image' ? 'display:none;' : ''; ?>">
                        <th scope="row">
                            <label for="invoice_bg_color"><?php _e('Background Color', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                   id="invoice_bg_color"
                                   name="elitedevs_invoice_invoice_bg_color"
                                   value="<?php echo esc_attr($invoice_bg_color); ?>"
                                   class="elitedevs-color-picker">
                            <p class="description"><?php _e('Choose background color for the invoice', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr class="bg-image-field" style="<?php echo $invoice_bg_type === 'color' ? 'display:none;' : ''; ?>">
                        <th scope="row">
                            <label for="invoice_bg_image"><?php _e('Background Image', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <div class="elitedevs-image-upload">
                                <input type="hidden"
                                       id="invoice_bg_image"
                                       name="elitedevs_invoice_invoice_bg_image"
                                       value="<?php echo esc_attr($invoice_bg_image); ?>">
                                <button type="button" class="button elitedevs-upload-btn" data-target="invoice_bg_image">
                                    <?php _e('Upload Background Image', 'elitedevs-invoice-generator'); ?>
                                </button>
                                <button type="button" class="button elitedevs-remove-btn" data-target="invoice_bg_image" style="<?php echo empty($invoice_bg_image) ? 'display:none;' : ''; ?>">
                                    <?php _e('Remove', 'elitedevs-invoice-generator'); ?>
                                </button>
                                <div class="elitedevs-image-preview" id="invoice_bg_image_preview">
                                    <?php if ($invoice_bg_image): ?>
                                        <img src="<?php echo esc_url($invoice_bg_image); ?>" alt="Background" style="max-width: 200px; height: auto;">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <p class="description"><?php _e('Upload a background image for the invoice (will be subtle/watermark)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="primary_color"><?php _e('Primary Color', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                   id="primary_color"
                                   name="elitedevs_invoice_primary_color"
                                   value="<?php echo esc_attr($primary_color); ?>"
                                   class="elitedevs-color-picker">
                            <p class="description"><?php _e('Main accent color used in invoice (headers, borders, etc.)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="accent_color"><?php _e('Accent Color', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text" id="accent_color" name="elitedevs_invoice_accent_color" value="<?php echo esc_attr($accent_color); ?>" class="elitedevs-color-picker">
                            <p class="description"><?php _e('Secondary accent color for highlights and accents', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label><?php _e('Typography - Headings', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <div style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
                                <div>
                                    <label for="heading_font_size"><?php _e('Font Size', 'elitedevs-invoice-generator'); ?></label><br>
                                    <input type="text"
                                           id="heading_font_size"
                                           name="elitedevs_invoice_heading_font_size"
                                           value="<?php echo esc_attr($heading_font_size); ?>"
                                           class="regular-text"
                                           placeholder="24px">
                                </div>
                                <div>
                                    <label for="heading_color"><?php _e('Color', 'elitedevs-invoice-generator'); ?></label><br>
                                    <input type="text"
                                           id="heading_color"
                                           name="elitedevs_invoice_heading_color"
                                           value="<?php echo esc_attr($heading_color); ?>"
                                           class="elitedevs-color-picker">
                                </div>
                            </div>
                            <p class="description"><?php _e('Styling for invoice headings and titles (e.g., 24px, 1.5rem, 1.5em)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label><?php _e('Typography - Body Text', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <div style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
                                <div>
                                    <label for="body_font_size"><?php _e('Font Size', 'elitedevs-invoice-generator'); ?></label><br>
                                    <input type="text"
                                           id="body_font_size"
                                           name="elitedevs_invoice_body_font_size"
                                           value="<?php echo esc_attr($body_font_size); ?>"
                                           class="regular-text"
                                           placeholder="14px">
                                </div>
                                <div>
                                    <label for="body_color"><?php _e('Color', 'elitedevs-invoice-generator'); ?></label><br>
                                    <input type="text"
                                           id="body_color"
                                           name="elitedevs_invoice_body_color"
                                           value="<?php echo esc_attr($body_color); ?>"
                                           class="elitedevs-color-picker">
                                </div>
                            </div>
                            <p class="description"><?php _e('Styling for invoice body text and details (e.g., 14px, 0.875rem, 0.875em)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Currency & Tax Tab -->
            <div id="currency-tax" class="tab-content">
                <h2><?php _e('Currency & Tax Settings', 'elitedevs-invoice-generator'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="currency_symbol"><?php _e('Currency Symbol', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                   id="currency_symbol"
                                   name="elitedevs_invoice_currency_symbol"
                                   value="<?php echo esc_attr($currency_symbol); ?>"
                                   class="small-text">
                            <p class="description"><?php _e('e.g., $, €, £, ₹', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="currency_position"><?php _e('Currency Position', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <select id="currency_position" name="elitedevs_invoice_currency_position">
                                <option value="before" <?php selected($currency_position, 'before'); ?>><?php _e('Before amount ($100)', 'elitedevs-invoice-generator'); ?></option>
                                <option value="after" <?php selected($currency_position, 'after'); ?>><?php _e('After amount (100$)', 'elitedevs-invoice-generator'); ?></option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="tax_enabled"><?php _e('Enable Tax', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" id="tax_enabled" name="elitedevs_invoice_tax_enabled" value="yes" <?php checked($tax_enabled, 'yes'); ?>>
                                <?php _e('Enable tax calculation on invoices', 'elitedevs-invoice-generator'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr class="tax-field">
                        <th scope="row">
                            <label for="tax_label"><?php _e('Tax Label', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="text"
                                   id="tax_label"
                                   name="elitedevs_invoice_tax_label"
                                   value="<?php echo esc_attr($tax_label); ?>"
                                   class="regular-text">
                            <p class="description"><?php _e('e.g., VAT, GST, Sales Tax', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                    <tr class="tax-field">
                        <th scope="row">
                            <label for="tax_rate"><?php _e('Tax Rate (%)', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <input type="number"
                                   id="tax_rate"
                                   name="elitedevs_invoice_tax_rate"
                                   value="<?php echo esc_attr($tax_rate); ?>"
                                   class="small-text"
                                   min="0"
                                   max="100"
                                   step="0.01">
                            <p class="description"><?php _e('Tax percentage (e.g., 10 for 10%)', 'elitedevs-invoice-generator'); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Advanced Settings Tab -->
            <div id="advanced" class="tab-content">
                <h2><?php _e('Advanced Settings', 'elitedevs-invoice-generator'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="delete_data_on_uninstall"><?php _e('Delete Data on Uninstall', 'elitedevs-invoice-generator'); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox"
                                       id="delete_data_on_uninstall"
                                       name="elitedevs_invoice_delete_data_on_uninstall"
                                       value="1"
                                       <?php checked($delete_data_on_uninstall, '1'); ?>>
                                <?php _e('Delete all plugin data when uninstalling', 'elitedevs-invoice-generator'); ?>
                            </label>
                            <p class="description" style="color: #d63638; font-weight: 500;">
                                <?php _e('⚠️ Warning: This will permanently delete all invoices, settings, and plugin data when you uninstall the plugin. This action cannot be undone!', 'elitedevs-invoice-generator'); ?>
                            </p>
                            <p class="description">
                                <?php _e('If unchecked, your data will be preserved even after uninstalling the plugin. You can reinstall later and your data will still be there.', 'elitedevs-invoice-generator'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <?php submit_button(__('Save Settings', 'elitedevs-invoice-generator')); ?>
    </form>
</div>
