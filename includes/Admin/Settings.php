<?php
namespace EliteDevs\InvoiceGenerator\Admin;

use EliteDevs\InvoiceGenerator\Settings_Helper;

class Settings
{
    public function __construct()
    {
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_post_elitedevs_save_invoice_settings', [$this, 'save_settings']);
    }

    public function register_settings()
    {
        // Register the single array option
        register_setting('elitedevs_invoice_settings', Settings_Helper::OPTION_NAME);
    }

    public function save_settings()
    {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to access this page.', 'elitedevs-invoice-generator'));
        }

        check_admin_referer('elitedevs_invoice_settings_nonce');

        // Fields that should use sanitize_textarea_field (preserve line breaks)
        $textarea_fields = ['company_address', 'default_footer_text'];

        // Fields that should use esc_url_raw (URLs)
        $url_fields = ['company_logo', 'signature_image', 'invoice_bg_image'];

        // All settings keys
        $settings_keys = [
            'company_name',
            'company_address',
            'company_phone',
            'company_email',
            'company_logo',
            'auto_invoice_number',
            'invoice_prefix',
            'invoice_start_number',
            'current_invoice_number',
            'auto_add_date',
            'default_footer_text',
            'signature_image',
            'currency_symbol',
            'currency_position',
            'tax_enabled',
            'tax_label',
            'tax_rate',
            'invoice_bg_type',
            'invoice_bg_color',
            'invoice_bg_image',
            'logo_width',
            'signature_width',
            'primary_color',
            'accent_color',
            'heading_font_size',
            'body_font_size',
            'heading_color',
            'body_color',
            'delete_data_on_uninstall',
        ];

        $new_settings = [];

        foreach ($settings_keys as $key) {
            $post_key = 'elitedevs_invoice_' . $key;

            if (isset($_POST[$post_key])) {
                $value = $_POST[$post_key];

                // Apply appropriate sanitization
                if (in_array($key, $textarea_fields)) {
                    $value = sanitize_textarea_field($value);
                } elseif (in_array($key, $url_fields)) {
                    $value = esc_url_raw($value);
                } else {
                    $value = sanitize_text_field($value);
                }

                $new_settings[$key] = $value;
            }
        }

        // Update all settings at once
        Settings_Helper::update_multiple($new_settings);

        wp_redirect(add_query_arg('settings-updated', 'true', wp_get_referer()));
        exit;
    }
}
