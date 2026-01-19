<?php
namespace EliteDevs\InvoiceGenerator;

class Plugin
{
    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->init_hooks();
    }

    private function init_hooks()
    {
        // Initialize admin
        if (is_admin()) {
            new Admin\AdminMenu();
            new Admin\Settings();
        }

        // Initialize frontend
        new Frontend\InvoiceForm();
        new Frontend\InvoicePreview();

        // Enqueue scripts and styles
        add_action('admin_enqueue_scripts', [$this, 'admin_enqueue_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'frontend_enqueue_scripts']);

        // Register shortcode
        add_shortcode('elitedevs_invoice_form', [Frontend\InvoiceForm::class, 'render_form']);
    }

    public function admin_enqueue_scripts($hook)
    {
        // Only load on our plugin pages
        if (strpos($hook, 'elitedevs-invoice') === false) {
            return;
        }

        wp_enqueue_media();

        // Enqueue WordPress color picker
        wp_enqueue_style('wp-color-picker');

        // Enqueue intl-tel-input for admin phone field
        wp_enqueue_style(
            'intl-tel-input-admin',
            'https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/css/intlTelInput.css',
            [],
            '19.5.6'
        );

        wp_enqueue_script(
            'intl-tel-input-admin',
            'https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/intlTelInput.min.js',
            [],
            '19.5.6',
            true
        );

        wp_enqueue_style(
            'elitedevs-invoice-admin',
            ELITEDEVS_INVOICE_PLUGIN_URL . 'assets/admin/css/admin.css',
            [],
            ELITEDEVS_INVOICE_VERSION
        );

        wp_enqueue_script(
            'elitedevs-invoice-admin',
            ELITEDEVS_INVOICE_PLUGIN_URL . 'assets/admin/js/admin.js',
            ['jquery', 'wp-color-picker', 'intl-tel-input-admin'],
            ELITEDEVS_INVOICE_VERSION,
            true
        );
    }

    public function frontend_enqueue_scripts()
    {
        // Enqueue intl-tel-input library for phone numbers
        wp_enqueue_style(
            'intl-tel-input',
            'https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/css/intlTelInput.css',
            [],
            '19.5.6'
        );

        wp_enqueue_style(
            'elitedevs-invoice-frontend',
            ELITEDEVS_INVOICE_PLUGIN_URL . 'assets/frontend/css/invoice.css',
            ['intl-tel-input'],
            ELITEDEVS_INVOICE_VERSION
        );

        wp_enqueue_script(
            'intl-tel-input',
            'https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/intlTelInput.min.js',
            [],
            '19.5.6',
            true
        );

        wp_enqueue_script(
            'elitedevs-invoice-frontend',
            ELITEDEVS_INVOICE_PLUGIN_URL . 'assets/frontend/js/invoice.js',
            ['jquery', 'intl-tel-input'],
            ELITEDEVS_INVOICE_VERSION,
            true
        );

        wp_localize_script('elitedevs-invoice-frontend', 'elitedevsInvoice', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('elitedevs_invoice_nonce'),
            'currencySymbol' => get_option('elitedevs_invoice_currency_symbol', '$'),
            'currencyPosition' => get_option('elitedevs_invoice_currency_position', 'before'),
            'taxEnabled' => get_option('elitedevs_invoice_tax_enabled', 'no'),
            'taxRate' => get_option('elitedevs_invoice_tax_rate', '0'),
        ]);
    }
}
