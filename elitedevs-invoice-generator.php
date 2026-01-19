<?php
/**
 * Plugin Name: EliteDevs Invoice Generator
 * Plugin URI: https://elitedevsintl.com
 * Description: A professional invoice generator plugin with customizable templates and PDF export functionality.
 * Version: 2.0.4
 * Author: Ibrahim Hossain
 * Author URI: https://elitedevsintl.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: elitedevs-invoice-generator
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('ELITEDEVS_INVOICE_VERSION', '2.0.4');
define('ELITEDEVS_INVOICE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ELITEDEVS_INVOICE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('ELITEDEVS_INVOICE_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'EliteDevs\\InvoiceGenerator\\';
    $base_dir = ELITEDEVS_INVOICE_PLUGIN_DIR . 'includes/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Initialize the plugin
function elitedevs_invoice_init()
{
    \EliteDevs\InvoiceGenerator\Plugin::get_instance();
}
add_action('plugins_loaded', 'elitedevs_invoice_init');

// Activation hook
register_activation_hook(__FILE__, function () {
    \EliteDevs\InvoiceGenerator\Activator::activate();
});

// Deactivation hook
register_deactivation_hook(__FILE__, function () {
    \EliteDevs\InvoiceGenerator\Deactivator::deactivate();
});
