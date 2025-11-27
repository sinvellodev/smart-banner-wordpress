<?php
/**
 * Plugin Name: Smart Banner
 * Plugin URI: https://example.com/smart-banner
 * Description: Plugin para mostrar banners inteligentes y personalizables en tu sitio WordPress
 * Version: 1.0.0
 * Author: Tu Nombre
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: smart-banner
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 */

// Si se accede directamente a este archivo, abortar
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Define las constantes del plugin
 */
// Versión del plugin
if (!defined('SMART_BANNER_VERSION')) {
    define('SMART_BANNER_VERSION', '1.0.0');
}

// Ruta del archivo principal del plugin
if (!defined('SMART_BANNER_FILE')) {
    define('SMART_BANNER_FILE', __FILE__);
}

// Ruta del directorio del plugin
if (!defined('SMART_BANNER_PATH')) {
    define('SMART_BANNER_PATH', plugin_dir_path(__FILE__));
}

// URL del directorio del plugin
if (!defined('SMART_BANNER_URL')) {
    define('SMART_BANNER_URL', plugin_dir_url(__FILE__));
}

// Nombre base del plugin
if (!defined('SMART_BANNER_BASENAME')) {
    define('SMART_BANNER_BASENAME', plugin_basename(__FILE__));
}

// Ruta de la carpeta de includes
if (!defined('SMART_BANNER_INCLUDES_PATH')) {
    define('SMART_BANNER_INCLUDES_PATH', SMART_BANNER_PATH . 'includes/');
}

// Ruta de la carpeta admin
if (!defined('SMART_BANNER_ADMIN_PATH')) {
    define('SMART_BANNER_ADMIN_PATH', SMART_BANNER_PATH . 'admin/');
}

// Ruta de la carpeta public
if (!defined('SMART_BANNER_PUBLIC_PATH')) {
    define('SMART_BANNER_PUBLIC_PATH', SMART_BANNER_PATH . 'public/');
}

// URL de assets
if (!defined('SMART_BANNER_ASSETS_URL')) {
    define('SMART_BANNER_ASSETS_URL', SMART_BANNER_URL . 'assets/');
}

/**
 * Función que se ejecuta cuando se activa el plugin
 */
function smart_banner_activate() {
    // Crear opciones por defecto
    $default_options = array(
        'enabled' => false,
        'banner_text' => '¡Bienvenido a nuestro sitio!',
        'banner_position' => 'top',
        'banner_bg_color' => '#333333',
        'banner_text_color' => '#ffffff',
        'show_close_button' => true,
        'auto_hide' => false,
        'auto_hide_delay' => 5000
    );

    // Solo agregar opciones si no existen
    if (false === get_option('smart_banner_settings')) {
        add_option('smart_banner_settings', $default_options);
    }

    // Limpiar caché si es necesario
    flush_rewrite_rules();
}

/**
 * Función que se ejecuta cuando se desactiva el plugin
 */
function smart_banner_deactivate() {
    // Limpiar caché
    flush_rewrite_rules();

    // Nota: No eliminamos las opciones aquí, solo al desinstalar
}

// Registrar hooks de activación y desactivación
register_activation_hook(__FILE__, 'smart_banner_activate');
register_deactivation_hook(__FILE__, 'smart_banner_deactivate');

/**
 * Cargar e inicializar el plugin
 */
function smart_banner_run() {
    // Cargar la clase principal
    require_once SMART_BANNER_INCLUDES_PATH . 'class-smart-banner.php';

    // Obtener instancia del plugin y ejecutar
    $plugin = Smart_Banner::get_instance();

    return $plugin;
}

// Iniciar el plugin
smart_banner_run();
