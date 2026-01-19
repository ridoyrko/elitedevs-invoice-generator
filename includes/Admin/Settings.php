<?php
namespace EliteDevs\InvoiceGenerator\Admin;

class Settings
{
    public function __construct()
    {
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_post_elitedevs_save_invoice_settings', [$this, 'save_settings']);
    }

    public function register_settings()
    {
        $settings = [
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
            // New styling options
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
        ];

        foreach ($settings as $setting) {
            register_setting('elitedevs_invoice_settings', 'elitedevs_invoice_' . $setting);
        }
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

        // All settings
        $settings = [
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
            // New styling options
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
        ];

        foreach ($settings as $setting) {
            $key = 'elitedevs_invoice_' . $setting;
            if (isset($_POST[$key])) {
                $value = $_POST[$key];

                // Apply appropriate sanitization
                if (in_array($setting, $textarea_fields)) {
                    $value = sanitize_textarea_field($value);
                } elseif (in_array($setting, $url_fields)) {
                    $value = esc_url_raw($value);
                } else {
                    $value = sanitize_text_field($value);
                }

                update_option($key, $value);
            }
        }

        wp_redirect(add_query_arg('settings-updated', 'true', wp_get_referer()));
        exit;
    }
}
