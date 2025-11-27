<?php
/**
 * Clase para gestionar la configuración del plugin
 *
 * @package Smart_Banner
 */

// Si se accede directamente a este archivo, abortar
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Clase Smart_Banner_Settings
 */
class Smart_Banner_Settings {

    /**
     * Nombre de la opción en la base de datos
     *
     * @var string
     */
    private $option_name = 'smart_banner_settings';

    /**
     * Opciones del plugin
     *
     * @var array
     */
    private $options;

    /**
     * Constructor
     */
    public function __construct() {
        $this->load_options();
        $this->init_hooks();
    }

    /**
     * Cargar opciones desde la base de datos
     */
    private function load_options() {
        $this->options = get_option($this->option_name, $this->get_default_options());
    }

    /**
     * Inicializar hooks
     */
    private function init_hooks() {
        add_action('admin_init', array($this, 'register_settings'));
    }

    /**
     * Registrar configuración con Settings API
     */
    public function register_settings() {
        register_setting(
            'smart_banner_settings_group',
            $this->option_name,
            array($this, 'sanitize_settings')
        );
    }

    /**
     * Obtener opciones por defecto
     *
     * @return array
     */
    public function get_default_options() {
        return array(
            'enabled' => false,
            'banner_text' => '¡Bienvenido a nuestro sitio!',
            'banner_position' => 'top',
            'banner_bg_color' => '#333333',
            'banner_text_color' => '#ffffff',
            'show_close_button' => true,
            'auto_hide' => false,
            'auto_hide_delay' => 5000,
            'button_text' => 'Más información',
            'button_url' => '',
            'show_button' => false
        );
    }

    /**
     * Obtener una opción específica
     *
     * @param string $key Clave de la opción
     * @param mixed $default Valor por defecto si no existe
     * @return mixed
     */
    public function get_option($key, $default = null) {
        if (isset($this->options[$key])) {
            return $this->options[$key];
        }

        $defaults = $this->get_default_options();
        if (isset($defaults[$key])) {
            return $defaults[$key];
        }

        return $default;
    }

    /**
     * Obtener todas las opciones
     *
     * @return array
     */
    public function get_all_options() {
        return $this->options;
    }

    /**
     * Actualizar una opción específica
     *
     * @param string $key Clave de la opción
     * @param mixed $value Valor de la opción
     * @return bool
     */
    public function update_option($key, $value) {
        $this->options[$key] = $value;
        return update_option($this->option_name, $this->options);
    }

    /**
     * Actualizar múltiples opciones
     *
     * @param array $options Opciones a actualizar
     * @return bool
     */
    public function update_options($options) {
        $this->options = array_merge($this->options, $options);
        return update_option($this->option_name, $this->options);
    }

    /**
     * Sanitizar configuración antes de guardar
     *
     * @param array $input Datos de entrada
     * @return array Datos sanitizados
     */
    public function sanitize_settings($input) {
        $sanitized = array();

        // Sanitizar cada campo
        if (isset($input['enabled'])) {
            $sanitized['enabled'] = (bool) $input['enabled'];
        }

        if (isset($input['banner_text'])) {
            $sanitized['banner_text'] = sanitize_textarea_field($input['banner_text']);
        }

        if (isset($input['banner_position'])) {
            $allowed_positions = array('top', 'bottom');
            $sanitized['banner_position'] = in_array($input['banner_position'], $allowed_positions)
                ? $input['banner_position']
                : 'top';
        }

        if (isset($input['banner_bg_color'])) {
            $sanitized['banner_bg_color'] = sanitize_hex_color($input['banner_bg_color']);
        }

        if (isset($input['banner_text_color'])) {
            $sanitized['banner_text_color'] = sanitize_hex_color($input['banner_text_color']);
        }

        if (isset($input['show_close_button'])) {
            $sanitized['show_close_button'] = (bool) $input['show_close_button'];
        }

        if (isset($input['auto_hide'])) {
            $sanitized['auto_hide'] = (bool) $input['auto_hide'];
        }

        if (isset($input['auto_hide_delay'])) {
            $sanitized['auto_hide_delay'] = absint($input['auto_hide_delay']);
        }

        if (isset($input['button_text'])) {
            $sanitized['button_text'] = sanitize_text_field($input['button_text']);
        }

        if (isset($input['button_url'])) {
            $sanitized['button_url'] = esc_url_raw($input['button_url']);
        }

        if (isset($input['show_button'])) {
            $sanitized['show_button'] = (bool) $input['show_button'];
        }

        return $sanitized;
    }

    /**
     * Resetear opciones a valores por defecto
     *
     * @return bool
     */
    public function reset_options() {
        $this->options = $this->get_default_options();
        return update_option($this->option_name, $this->options);
    }
}
