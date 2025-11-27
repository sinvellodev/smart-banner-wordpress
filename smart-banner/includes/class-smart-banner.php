<?php
/**
 * Clase principal del plugin Smart Banner
 *
 * @package Smart_Banner
 */

// Si se accede directamente a este archivo, abortar
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Clase Smart_Banner
 */
class Smart_Banner {

    /**
     * Instancia única de la clase (Singleton)
     *
     * @var Smart_Banner
     */
    private static $instance = null;

    /**
     * Versión del plugin
     *
     * @var string
     */
    private $version;

    /**
     * Configuración del plugin
     *
     * @var Smart_Banner_Settings
     */
    private $settings;

    /**
     * Constructor privado para Singleton
     */
    private function __construct() {
        $this->version = SMART_BANNER_VERSION;
        $this->load_dependencies();
        $this->init_hooks();
    }

    /**
     * Obtener instancia única (Singleton)
     *
     * @return Smart_Banner
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Cargar dependencias del plugin
     */
    private function load_dependencies() {
        // Cargar clase de configuración
        require_once SMART_BANNER_INCLUDES_PATH . 'class-smart-banner-settings.php';

        // Cargar clase de administración
        if (is_admin()) {
            require_once SMART_BANNER_ADMIN_PATH . 'class-smart-banner-admin.php';
        }

        // Cargar clase pública
        require_once SMART_BANNER_PUBLIC_PATH . 'class-smart-banner-public.php';
    }

    /**
     * Inicializar hooks de WordPress
     */
    private function init_hooks() {
        // Hook de inicialización
        add_action('init', array($this, 'init'));

        // Hook para cargar textdomain
        add_action('plugins_loaded', array($this, 'load_textdomain'));

        // Inicializar configuración
        $this->settings = new Smart_Banner_Settings();

        // Inicializar área de administración
        if (is_admin()) {
            $admin = new Smart_Banner_Admin();
        }

        // Inicializar área pública
        $public = new Smart_Banner_Public();
    }

    /**
     * Inicialización del plugin
     */
    public function init() {
        // Acciones de inicialización
        do_action('smart_banner_init');
    }

    /**
     * Cargar textdomain para traducciones
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'smart-banner',
            false,
            dirname(SMART_BANNER_BASENAME) . '/languages/'
        );
    }

    /**
     * Obtener versión del plugin
     *
     * @return string
     */
    public function get_version() {
        return $this->version;
    }

    /**
     * Obtener instancia de configuración
     *
     * @return Smart_Banner_Settings
     */
    public function get_settings() {
        return $this->settings;
    }
}
