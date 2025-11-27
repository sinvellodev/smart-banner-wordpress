<?php
/**
 * Clase para el área pública del plugin
 *
 * @package Smart_Banner
 */

// Si se accede directamente a este archivo, abortar
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Clase Smart_Banner_Public
 */
class Smart_Banner_Public {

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
        // Solo cargar si el banner está activado
        if ($this->settings->get_option('enabled', false)) {
            add_action('wp_enqueue_scripts', array($this, 'enqueue_public_assets'));
            add_action('wp_footer', array($this, 'render_banner'), 100);
        }
    }

    /**
     * Cargar assets públicos (CSS/JS)
     */
    public function enqueue_public_assets() {
        // CSS del banner
        wp_enqueue_style(
            'smart-banner-public-css',
            SMART_BANNER_ASSETS_URL . 'css/public.css',
            array(),
            SMART_BANNER_VERSION
        );

        // JS del banner
        wp_enqueue_script(
            'smart-banner-public-js',
            SMART_BANNER_ASSETS_URL . 'js/public.js',
            array('jquery'),
            SMART_BANNER_VERSION,
            true
        );

        // Pasar configuración al JavaScript
        wp_localize_script(
            'smart-banner-public-js',
            'smartBannerConfig',
            array(
                'autoHide' => $this->settings->get_option('auto_hide', false),
                'autoHideDelay' => $this->settings->get_option('auto_hide_delay', 5000),
                'showCloseButton' => $this->settings->get_option('show_close_button', true)
            )
        );
    }

    /**
     * Renderizar el banner en el frontend
     */
    public function render_banner() {
        $options = $this->settings->get_all_options();

        // Verificar si el banner fue cerrado en esta sesión
        if (isset($_COOKIE['smart_banner_closed'])) {
            return;
        }

        $position = esc_attr($options['banner_position']);
        $bg_color = esc_attr($options['banner_bg_color']);
        $text_color = esc_attr($options['banner_text_color']);
        $banner_text = wp_kses_post($options['banner_text']);
        $show_close = $options['show_close_button'];
        $show_button = $options['show_button'];
        $button_text = esc_html($options['button_text']);
        $button_url = esc_url($options['button_url']);

        ?>
        <div id="smart-banner" class="smart-banner smart-banner-<?php echo $position; ?>" style="background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>;" data-position="<?php echo $position; ?>">
            <div class="smart-banner-container">
                <div class="smart-banner-content">
                    <p class="smart-banner-text"><?php echo $banner_text; ?></p>
                </div>

                <?php if ($show_button && !empty($button_url)): ?>
                <div class="smart-banner-actions">
                    <a href="<?php echo $button_url; ?>" class="smart-banner-button" style="color: <?php echo $text_color; ?>; border-color: <?php echo $text_color; ?>;">
                        <?php echo $button_text; ?>
                    </a>
                </div>
                <?php endif; ?>

                <?php if ($show_close): ?>
                <button type="button" class="smart-banner-close" aria-label="<?php esc_attr_e('Cerrar banner', 'smart-banner'); ?>" style="color: <?php echo $text_color; ?>;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
