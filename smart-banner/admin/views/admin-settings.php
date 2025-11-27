<?php
/**
 * Vista de la página de configuración del plugin
 *
 * @package Smart_Banner
 */

// Si se accede directamente a este archivo, abortar
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <?php settings_errors('smart_banner_messages'); ?>

    <form method="post" action="">
        <?php wp_nonce_field('smart_banner_settings_nonce'); ?>

        <table class="form-table" role="presentation">
            <tbody>
                <!-- Activar/Desactivar Banner -->
                <tr>
                    <th scope="row">
                        <label for="enabled">
                            <?php esc_html_e('Activar Banner', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <label for="enabled">
                            <input
                                type="checkbox"
                                id="enabled"
                                name="enabled"
                                value="1"
                                <?php checked($options['enabled'], true); ?>
                            />
                            <?php esc_html_e('Mostrar el banner en el sitio web', 'smart-banner'); ?>
                        </label>
                    </td>
                </tr>

                <!-- Texto del Banner -->
                <tr>
                    <th scope="row">
                        <label for="banner_text">
                            <?php esc_html_e('Texto del Banner', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <textarea
                            id="banner_text"
                            name="banner_text"
                            rows="3"
                            class="large-text"
                        ><?php echo esc_textarea($options['banner_text']); ?></textarea>
                        <p class="description">
                            <?php esc_html_e('El texto que se mostrará en el banner.', 'smart-banner'); ?>
                        </p>
                    </td>
                </tr>

                <!-- Posición del Banner -->
                <tr>
                    <th scope="row">
                        <label for="banner_position">
                            <?php esc_html_e('Posición del Banner', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <select id="banner_position" name="banner_position">
                            <option value="top" <?php selected($options['banner_position'], 'top'); ?>>
                                <?php esc_html_e('Superior', 'smart-banner'); ?>
                            </option>
                            <option value="bottom" <?php selected($options['banner_position'], 'bottom'); ?>>
                                <?php esc_html_e('Inferior', 'smart-banner'); ?>
                            </option>
                        </select>
                        <p class="description">
                            <?php esc_html_e('Donde aparecerá el banner en la página.', 'smart-banner'); ?>
                        </p>
                    </td>
                </tr>

                <!-- Color de Fondo -->
                <tr>
                    <th scope="row">
                        <label for="banner_bg_color">
                            <?php esc_html_e('Color de Fondo', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="banner_bg_color"
                            name="banner_bg_color"
                            value="<?php echo esc_attr($options['banner_bg_color']); ?>"
                            class="color-picker"
                        />
                        <p class="description">
                            <?php esc_html_e('Color de fondo del banner.', 'smart-banner'); ?>
                        </p>
                    </td>
                </tr>

                <!-- Color de Texto -->
                <tr>
                    <th scope="row">
                        <label for="banner_text_color">
                            <?php esc_html_e('Color de Texto', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="banner_text_color"
                            name="banner_text_color"
                            value="<?php echo esc_attr($options['banner_text_color']); ?>"
                            class="color-picker"
                        />
                        <p class="description">
                            <?php esc_html_e('Color del texto del banner.', 'smart-banner'); ?>
                        </p>
                    </td>
                </tr>

                <!-- Mostrar Botón de Cerrar -->
                <tr>
                    <th scope="row">
                        <label for="show_close_button">
                            <?php esc_html_e('Botón de Cerrar', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <label for="show_close_button">
                            <input
                                type="checkbox"
                                id="show_close_button"
                                name="show_close_button"
                                value="1"
                                <?php checked($options['show_close_button'], true); ?>
                            />
                            <?php esc_html_e('Mostrar botón para cerrar el banner', 'smart-banner'); ?>
                        </label>
                    </td>
                </tr>

                <!-- Auto-ocultar -->
                <tr>
                    <th scope="row">
                        <label for="auto_hide">
                            <?php esc_html_e('Auto-ocultar', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <label for="auto_hide">
                            <input
                                type="checkbox"
                                id="auto_hide"
                                name="auto_hide"
                                value="1"
                                <?php checked($options['auto_hide'], true); ?>
                            />
                            <?php esc_html_e('Ocultar el banner automáticamente después de un tiempo', 'smart-banner'); ?>
                        </label>
                    </td>
                </tr>

                <!-- Tiempo de Auto-ocultado -->
                <tr>
                    <th scope="row">
                        <label for="auto_hide_delay">
                            <?php esc_html_e('Tiempo de Auto-ocultado', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <input
                            type="number"
                            id="auto_hide_delay"
                            name="auto_hide_delay"
                            value="<?php echo esc_attr($options['auto_hide_delay']); ?>"
                            min="1000"
                            step="1000"
                            class="small-text"
                        /> ms
                        <p class="description">
                            <?php esc_html_e('Tiempo en milisegundos antes de ocultar el banner (1000ms = 1 segundo).', 'smart-banner'); ?>
                        </p>
                    </td>
                </tr>

                <!-- Mostrar Botón de Acción -->
                <tr>
                    <th scope="row">
                        <label for="show_button">
                            <?php esc_html_e('Mostrar Botón de Acción', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <label for="show_button">
                            <input
                                type="checkbox"
                                id="show_button"
                                name="show_button"
                                value="1"
                                <?php checked($options['show_button'], true); ?>
                            />
                            <?php esc_html_e('Mostrar un botón de acción en el banner', 'smart-banner'); ?>
                        </label>
                    </td>
                </tr>

                <!-- Texto del Botón -->
                <tr>
                    <th scope="row">
                        <label for="button_text">
                            <?php esc_html_e('Texto del Botón', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="button_text"
                            name="button_text"
                            value="<?php echo esc_attr($options['button_text']); ?>"
                            class="regular-text"
                        />
                        <p class="description">
                            <?php esc_html_e('Texto que aparecerá en el botón de acción.', 'smart-banner'); ?>
                        </p>
                    </td>
                </tr>

                <!-- URL del Botón -->
                <tr>
                    <th scope="row">
                        <label for="button_url">
                            <?php esc_html_e('URL del Botón', 'smart-banner'); ?>
                        </label>
                    </th>
                    <td>
                        <input
                            type="url"
                            id="button_url"
                            name="button_url"
                            value="<?php echo esc_url($options['button_url']); ?>"
                            class="regular-text"
                            placeholder="https://"
                        />
                        <p class="description">
                            <?php esc_html_e('URL a la que redirigirá el botón.', 'smart-banner'); ?>
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>

        <?php submit_button(__('Guardar Cambios', 'smart-banner'), 'primary', 'smart_banner_save_settings'); ?>
    </form>
</div>
