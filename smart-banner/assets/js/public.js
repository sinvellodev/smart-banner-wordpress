/**
 * JavaScript para el banner público
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        var $banner = $('#smart-banner');

        if (!$banner.length) {
            return;
        }

        // Obtener configuración
        var config = typeof smartBannerConfig !== 'undefined' ? smartBannerConfig : {};
        var autoHide = config.autoHide || false;
        var autoHideDelay = parseInt(config.autoHideDelay) || 5000;
        var showCloseButton = config.showCloseButton !== false;

        // Auto-ocultar el banner si está configurado
        if (autoHide) {
            setTimeout(function() {
                closeBanner();
            }, autoHideDelay);
        }

        // Manejar clic en botón de cerrar
        if (showCloseButton) {
            $('.smart-banner-close').on('click', function(e) {
                e.preventDefault();
                closeBanner();
            });
        }

        /**
         * Cerrar el banner con animación
         */
        function closeBanner() {
            $banner.addClass('hiding');

            // Esperar a que termine la animación antes de ocultar
            setTimeout(function() {
                $banner.hide();
                // Guardar en cookie que el banner fue cerrado (expira en 1 día)
                setCookie('smart_banner_closed', '1', 1);
            }, 300);
        }

        /**
         * Establecer una cookie
         */
        function setCookie(name, value, days) {
            var expires = '';
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = '; expires=' + date.toUTCString();
            }
            document.cookie = name + '=' + (value || '') + expires + '; path=/';
        }

        /**
         * Obtener una cookie
         */
        function getCookie(name) {
            var nameEQ = name + '=';
            var ca = document.cookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) === ' ') {
                    c = c.substring(1, c.length);
                }
                if (c.indexOf(nameEQ) === 0) {
                    return c.substring(nameEQ.length, c.length);
                }
            }
            return null;
        }

        // Ajustar el padding del body para que el contenido no quede debajo del banner
        adjustBodyPadding();

        /**
         * Ajustar padding del body según la posición del banner
         */
        function adjustBodyPadding() {
            var bannerHeight = $banner.outerHeight();
            var position = $banner.data('position');

            if (position === 'top') {
                $('body').css('padding-top', bannerHeight + 'px');
            } else if (position === 'bottom') {
                $('body').css('padding-bottom', bannerHeight + 'px');
            }

            // Remover padding cuando se cierra el banner
            $banner.on('transitionend', function() {
                if ($banner.hasClass('hiding')) {
                    if (position === 'top') {
                        $('body').css('padding-top', '0');
                    } else if (position === 'bottom') {
                        $('body').css('padding-bottom', '0');
                    }
                }
            });
        }

        // Reajustar en cambios de tamaño de ventana
        $(window).on('resize', function() {
            if ($banner.is(':visible') && !$banner.hasClass('hiding')) {
                adjustBodyPadding();
            }
        });
    });

})(jQuery);
