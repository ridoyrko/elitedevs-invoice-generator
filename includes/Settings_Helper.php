<?php
namespace EliteDevs\InvoiceGenerator;

/**
 * Settings Helper Class
 *
 * Manages all plugin settings in a single array option
 * Provides helper methods to get and update settings
 */
class Settings_Helper
{
    /**
     * Option name in database
     */
    const OPTION_NAME = 'elitedevs_invoice_settings';

    /**
     * Default settings
     */
    private static $defaults = [
        // Company Details
        'company_name' => '',
        'company_address' => '',
        'company_phone' => '',
        'company_email' => '',
        'company_logo' => '',
        'signature_image' => '',

        // Invoice Settings
        'auto_invoice_number' => 'yes',
        'invoice_prefix' => 'INV-',
        'invoice_start_number' => '1000',
        'current_invoice_number' => '1000',
        'auto_add_date' => 'yes',
        'default_footer_text' => 'Thank you for your business!',

        // Currency Settings
        'currency_symbol' => '$',
        'currency_position' => 'before',

        // Tax Settings
        'tax_enabled' => 'no',
        'tax_label' => 'Tax',
        'tax_rate' => '0',

        // Styling Options
        'invoice_bg_type' => 'color',
        'invoice_bg_color' => '#ffffff',
        'invoice_bg_image' => '',
        'logo_width' => '200',
        'signature_width' => '200',
        'primary_color' => '#6366f1',
        'accent_color' => '#8b5cf6',
        'heading_font_size' => '24',
        'body_font_size' => '14',
        'heading_color' => '#1f2937',
        'body_color' => '#6b7280',
        'background_color' => '#ffffff',

        // Advanced Settings
        'delete_data_on_uninstall' => '0',
    ];

    /**
     * Get all settings
     *
     * @return array All settings with defaults
     */
    public static function get_all()
    {
        $settings = get_option(self::OPTION_NAME, []);

        // Merge with defaults to ensure all keys exist
        return wp_parse_args($settings, self::$defaults);
    }

    /**
     * Get a single setting value
     *
     * @param string $key Setting key
     * @param mixed $default Default value if not found
     * @return mixed Setting value
     */
    public static function get($key, $default = null)
    {
        $settings = self::get_all();

        if (isset($settings[$key])) {
            return $settings[$key];
        }

        // Return provided default or default from defaults array
        return $default !== null ? $default : (self::$defaults[$key] ?? '');
    }

    /**
     * Update a single setting
     *
     * @param string $key Setting key
     * @param mixed $value Setting value
     * @return bool True on success
     */
    public static function update($key, $value)
    {
        $settings = self::get_all();
        $settings[$key] = $value;

        return update_option(self::OPTION_NAME, $settings);
    }

    /**
     * Update multiple settings at once
     *
     * @param array $new_settings Associative array of settings
     * @return bool True on success
     */
    public static function update_multiple($new_settings)
    {
        $settings = self::get_all();

        foreach ($new_settings as $key => $value) {
            $settings[$key] = $value;
        }

        return update_option(self::OPTION_NAME, $settings);
    }

    /**
     * Delete all settings
     *
     * @return bool True on success
     */
    public static function delete_all()
    {
        return delete_option(self::OPTION_NAME);
    }

    /**
     * Reset to defaults
     *
     * @return bool True on success
     */
    public static function reset()
    {
        return update_option(self::OPTION_NAME, self::$defaults);
    }

    /**
     * Get default value for a setting
     *
     * @param string $key Setting key
     * @return mixed Default value
     */
    public static function get_default($key)
    {
        return self::$defaults[$key] ?? '';
    }

    /**
     * Check if a setting exists
     *
     * @param string $key Setting key
     * @return bool True if exists
     */
    public static function has($key)
    {
        return array_key_exists($key, self::$defaults);
    }
}
