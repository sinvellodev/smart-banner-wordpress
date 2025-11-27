<?php
/**
 * Clase para el área de administración del plugin
 *
 * @package Smart_Banner
 */

// Si se accede directamente a este archivo, abortar
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Clase Smart_Banner_Admin
 */
class Smart_Banner_Admin {

    /**
     * Instancia de configuración
     *
     * @var Smart_Banner_Settings
     */
    private $settings;

    /**
     * Constructor
     */
    public function __construct() {
        $this->settings = new Smart_Banner_Settings();
        $this->init_hooks();
    }

    /**
     * Inicializar hooks
     */
    private function init_hooks() {
        // Agregar menú de administración
        add_action('admin_menu', array($this, 'add_admin_menu'));

        // Registrar scripts y estilos del admin
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));

        // Link de configuración en la lista de plugins
        add_filter('plugin_action_links_' . SMART_BANNER_BASENAME, array($this, 'add_settings_link'));
    }

    /**
     * Agregar menú en el panel de administración
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Smart Banner', 'smart-banner'),           // Título de la página
            __('Smart Banner', 'smart-banner'),           // Título del menú
            'manage_options',                              // Capacidad requerida
            'smart-banner',                                // Slug del menú
            array($this, 'render_admin_page'),            // Función callback
            'dashicons-megaphone',                         // Icono
            30                                             // Posición
        );

        add_submenu_page(
            'smart-banner',                                // Menú padre
            __('Configuración', 'smart-banner'),          // Título de la página
            __('Configuración', 'smart-banner'),          // Título del menú
            'manage_options',                              // Capacidad requerida
            'smart-banner',                                // Slug del menú (mismo que el padre para que sea la página principal)
            array($this, 'render_admin_page')             // Función callback
        );
    }

    /**
     * Renderizar página de administración
     */
    public function render_admin_page() {
        // Verificar permisos
        if (!current_user_can('manage_options')) {
            wp_die(__('No tienes permisos suficientes para acceder a esta página.', 'smart-banner'));
        }

        // Guardar configuración si se envió el formulario
        if (isset($_POST['smart_banner_save_settings']) && check_admin_referer('smart_banner_settings_nonce')) {
            $this->save_settings();
        }

        // Obtener opciones actuales
        $options = $this->settings->get_all_options();

        // Incluir la vista
        include_once SMART_BANNER_ADMIN_PATH . 'views/admin-settings.php';
    }

    /**
     * Guardar configuración
     */
    private function save_settings() {
        $settings_to_save = array(
            'enabled' => isset($_POST['enabled']) ? true : false,
            'banner_text' => isset($_POST['banner_text']) ? sanitize_textarea_field($_POST['banner_text']) : '',
            'banner_position' => isset($_POST['banner_position']) ? sanitize_text_field($_POST['banner_position']) : 'top',
            'banner_bg_color' => isset($_POST['banner_bg_color']) ? sanitize_hex_color($_POST['banner_bg_color']) : '#333333',
            'banner_text_color' => isset($_POST['banner_text_color']) ? sanitize_hex_color($_POST['banner_text_color']) : '#ffffff',
            'show_close_button' => isset($_POST['show_close_button']) ? true : false,
            'auto_hide' => isset($_POST['auto_hide']) ? true : false,
            'auto_hide_delay' => isset($_POST['auto_hide_delay']) ? absint($_POST['auto_hide_delay']) : 5000,
            'show_button' => isset($_POST['show_button']) ? true : false,
            'button_text' => isset($_POST['button_text']) ? sanitize_text_field($_POST['button_text']) : '',
            'button_url' => isset($_POST['button_url']) ? esc_url_raw($_POST['button_url']) : ''
        );

        if ($this->settings->update_options($settings_to_save)) {
            add_settings_error(
                'smart_banner_messages',
                'smart_banner_message',
                __('Configuración guardada correctamente.', 'smart-banner'),
                'updated'
            );
        } else {
            add_settings_error(
                'smart_banner_messages',
                'smart_banner_message',
                __('Error al guardar la configuración.', 'smart-banner'),
                'error'
            );
        }
    }

    /**
     * Cargar assets (CSS/JS) del admin
     *
     * @param string $hook Página actual del admin
     */
    public function enqueue_admin_assets($hook) {
        // Solo cargar en nuestra página de configuración
        if ($hook !== 'toplevel_page_smart-banner') {
            return;
        }

        // Cargar WordPress Color Picker
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');

        // CSS del admin
        wp_enqueue_style(
            'smart-banner-admin-css',
            SMART_BANNER_ASSETS_URL . 'css/admin.css',
            array(),
            SMART_BANNER_VERSION
        );

        // JS del admin
        wp_enqueue_script(
            'smart-banner-admin-js',
            SMART_BANNER_ASSETS_URL . 'js/admin.js',
            array('jquery', 'wp-color-picker'),
            SMART_BANNER_VERSION,
            true
        );
    }

    /**
     * Agregar link de configuración en la lista de plugins
     *
     * @param array $links Links actuales
     * @return array Links modificados
     */
    public function add_settings_link($links) {
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            admin_url('admin.php?page=smart-banner'),
            __('Configuración', 'smart-banner')
        );

        array_unshift($links, $settings_link);

        return $links;
    }
}
