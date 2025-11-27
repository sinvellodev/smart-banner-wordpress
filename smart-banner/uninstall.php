<?php
/**
 * Archivo de desinstalación del plugin
 *
 * Este archivo se ejecuta cuando el plugin es desinstalado desde WordPress
 *
 * @package Smart_Banner
 */

// Si no se llama desde WordPress, salir
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * Eliminar todas las opciones del plugin
 */
function smart_banner_uninstall() {
    // Eliminar opciones del plugin
    delete_option('smart_banner_settings');

    // Limpiar caché
    wp_cache_flush();
}

// Ejecutar desinstalación
smart_banner_uninstall();
