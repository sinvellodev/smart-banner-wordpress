/**
 * JavaScript para el área de administración
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Inicializar color pickers
        if (typeof $.fn.wpColorPicker !== 'undefined') {
            $('.color-picker').wpColorPicker();
        }

        // Mostrar/ocultar campo de delay según el estado de auto_hide
        var $autoHideCheckbox = $('#auto_hide');
        var $autoHideDelayRow = $('#auto_hide_delay').closest('tr');

        function toggleAutoHideDelay() {
            if ($autoHideCheckbox.is(':checked')) {
                $autoHideDelayRow.show();
            } else {
                $autoHideDelayRow.hide();
            }
        }

        toggleAutoHideDelay();
        $autoHideCheckbox.on('change', toggleAutoHideDelay);

        // Mostrar/ocultar campos del botón según el estado de show_button
        var $showButtonCheckbox = $('#show_button');
        var $buttonTextRow = $('#button_text').closest('tr');
        var $buttonUrlRow = $('#button_url').closest('tr');

        function toggleButtonFields() {
            if ($showButtonCheckbox.is(':checked')) {
                $buttonTextRow.show();
                $buttonUrlRow.show();
            } else {
                $buttonTextRow.hide();
                $buttonUrlRow.hide();
            }
        }

        toggleButtonFields();
        $showButtonCheckbox.on('change', toggleButtonFields);

        // Validación del formulario
        $('form').on('submit', function(e) {
            var errors = [];

            // Validar que el texto del banner no esté vacío si está activado
            if ($('#enabled').is(':checked')) {
                var bannerText = $('#banner_text').val().trim();
                if (bannerText === '') {
                    errors.push('El texto del banner no puede estar vacío cuando el banner está activado.');
                }
            }

            // Validar campos del botón si está activado
            if ($('#show_button').is(':checked')) {
                var buttonText = $('#button_text').val().trim();
                var buttonUrl = $('#button_url').val().trim();

                if (buttonText === '') {
                    errors.push('El texto del botón no puede estar vacío cuando el botón está activado.');
                }

                if (buttonUrl === '') {
                    errors.push('La URL del botón no puede estar vacía cuando el botón está activado.');
                }
            }

            // Mostrar errores si existen
            if (errors.length > 0) {
                e.preventDefault();
                alert('Por favor, corrige los siguientes errores:\n\n' + errors.join('\n'));
                return false;
            }
        });
    });

})(jQuery);
