# Smart Banner - Plugin de WordPress

> Plugin desarrollado para la ponencia de WordPress en Ponferrada - 27 de Noviembre de 2025

## Descripción

Smart Banner es un plugin de WordPress profesional que permite mostrar banners inteligentes y completamente personalizables en cualquier sitio web. Este proyecto fue desarrollado como parte de una ponencia educativa sobre desarrollo de plugins de WordPress.

## Características Principales

- ✅ **Banner Totalmente Personalizable** - Controla texto, colores y posicionamiento
- ✅ **Posicionamiento Flexible** - Superior o inferior de la página
- ✅ **Personalización de Colores** - Selector de color para fondo y texto
- ✅ **Botón de Cerrar Opcional** - Permite a los usuarios ocultar el banner
- ✅ **Auto-ocultado Configurable** - Ocultar automáticamente después de X segundos
- ✅ **Botón de Acción CTA** - Incluye botón con URL personalizable
- ✅ **Diseño Responsive** - Se adapta a todos los dispositivos
- ✅ **Animaciones Suaves** - Transiciones CSS profesionales
- ✅ **Sistema de Cookies** - Recuerda si el usuario cerró el banner
- ✅ **Panel de Administración Intuitivo** - Interfaz fácil de usar

## Requisitos

- **WordPress**: 5.0 o superior
- **PHP**: 7.2 o superior

## Instalación

### Opción 1: Instalación Manual

```bash
# 1. Descarga o clona el repositorio
git clone https://github.com/TU_USUARIO/smart-banner-wp.git

# 2. Copia la carpeta smart-banner al directorio de plugins
cp -r smart-banner /ruta/a/wordpress/wp-content/plugins/

# 3. Activa el plugin desde el panel de WordPress
```

### Opción 2: Desde WordPress

1. Descarga el archivo `smart-banner.zip`
2. Ve a tu panel de WordPress → Plugins → Añadir nuevo
3. Haz clic en "Subir plugin"
4. Selecciona el archivo zip y haz clic en "Instalar ahora"
5. Activa el plugin

## Configuración

Una vez instalado y activado:

1. Ve al menú **"Smart Banner"** en tu panel de administración de WordPress
2. Configura las siguientes opciones:

   - **Activar Banner**: Habilita/deshabilita el banner
   - **Texto del Banner**: Mensaje principal a mostrar
   - **Posición**: Superior o inferior
   - **Color de Fondo**: Personaliza el fondo
   - **Color de Texto**: Personaliza el texto
   - **Botón de Cerrar**: Permitir cerrar el banner
   - **Auto-ocultar**: Ocultar automáticamente
   - **Tiempo de Auto-ocultado**: Duración en milisegundos
   - **Botón de Acción**: Añade un CTA con enlace
   - **Texto del Botón**: Texto del CTA
   - **URL del Botón**: Destino del enlace

3. Guarda los cambios
4. Visita tu sitio para ver el banner en acción

## Estructura del Proyecto

```
Plugin WP/
├── smart-banner/              # Código fuente del plugin
│   ├── admin/                 # Área de administración
│   │   ├── class-smart-banner-admin.php
│   │   └── views/
│   │       └── admin-settings.php
│   ├── assets/                # Recursos estáticos
│   │   ├── css/
│   │   │   ├── admin.css
│   │   │   └── public.css
│   │   ├── js/
│   │   │   ├── admin.js
│   │   │   └── public.js
│   │   └── images/
│   ├── includes/              # Clases principales
│   │   ├── class-smart-banner.php
│   │   └── class-smart-banner-settings.php
│   ├── public/                # Área pública
│   │   └── class-smart-banner-public.php
│   ├── smart-banner.php       # Archivo principal del plugin
│   ├── uninstall.php          # Script de desinstalación
│   └── README.md              # Documentación del plugin
├── smart-banner.zip           # Versión empaquetada
└── README.md                  # Este archivo
```

## Arquitectura del Plugin

El plugin sigue las mejores prácticas de desarrollo de WordPress:

### Patrón de Diseño

- **OOP (Programación Orientada a Objetos)**: Clases reutilizables y mantenibles
- **Singleton Pattern**: Para la clase principal
- **Separation of Concerns**: Admin, Public e Includes separados

### Componentes Principales

1. **Smart_Banner** (`includes/class-smart-banner.php`): Clase principal que coordina todo
2. **Smart_Banner_Settings** (`includes/class-smart-banner-settings.php`): Gestiona la configuración
3. **Smart_Banner_Admin** (`admin/class-smart-banner-admin.php`): Panel de administración
4. **Smart_Banner_Public** (`public/class-smart-banner-public.php`): Funcionalidad frontend

### Hooks y Acciones

El plugin utiliza el sistema de hooks de WordPress:

- `register_activation_hook`: Configura valores por defecto
- `register_deactivation_hook`: Limpia caché
- `admin_menu`: Añade menú de administración
- `admin_enqueue_scripts`: Carga assets del admin
- `wp_enqueue_scripts`: Carga assets públicos
- `wp_footer`: Renderiza el banner

## Uso del API de Configuración

```php
// Obtener configuración actual
$settings = get_option('smart_banner_settings');

// Verificar si el banner está activado
if (isset($settings['enabled']) && $settings['enabled']) {
    // El banner está activo
}
```

## Desarrollo

### Contribuir

1. Haz fork del repositorio
2. Crea una rama para tu feature (`git checkout -b feature/NuevaCaracteristica`)
3. Haz commit de tus cambios (`git commit -am 'Añade nueva característica'`)
4. Push a la rama (`git push origin feature/NuevaCaracteristica`)
5. Crea un Pull Request

### Testing Local

```bash
# Instalar WordPress localmente (usando Local, XAMPP, MAMP, etc.)
# Copiar el plugin a wp-content/plugins/
# Activar WP_DEBUG en wp-config.php

define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

## Preguntas Frecuentes

**¿Es compatible con todos los temas de WordPress?**
Sí, el plugin utiliza hooks estándar de WordPress y funciona con cualquier tema bien codificado.

**¿Afecta al rendimiento del sitio?**
No, el plugin es muy ligero y solo carga los recursos necesarios.

**¿Puedo usar HTML en el texto del banner?**
Sí, el plugin sanitiza el HTML de forma segura permitiendo etiquetas básicas.

**¿Funciona con caché?**
Sí, es compatible con los principales plugins de caché de WordPress.

## Seguridad

El plugin implementa las siguientes medidas de seguridad:

- ✅ Validación y sanitización de todas las entradas
- ✅ Escapado de todas las salidas
- ✅ Verificación de nonces en formularios
- ✅ Verificación de capacidades de usuario
- ✅ Protección contra acceso directo a archivos

## Roadmap

- [ ] Soporte para múltiples banners
- [ ] Reglas de visualización por página/categoría
- [ ] A/B Testing integrado
- [ ] Estadísticas de clicks
- [ ] Integración con email marketing
- [ ] Plantillas predefinidas

## Ponencia WordPress Ponferrada 2025

Este plugin fue desarrollado específicamente para demostrar:

- Estructura profesional de un plugin de WordPress
- Uso correcto del API de Settings
- Implementación de panel de administración
- Enqueue de scripts y estilos
- Buenas prácticas de seguridad
- Patrón Singleton en WordPress
- Hooks y filtros de WordPress
- Internacionalización (i18n)

**Fecha**: 27 de Noviembre de 2025
**Ubicación**: Ponferrada, España
**Tema**: Desarrollo Profesional de Plugins de WordPress

## Licencia

Este plugin está licenciado bajo GPL v2 o posterior.

```
Copyright (C) 2025

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
```

## Autor

Desarrollado con ❤️ para la comunidad de WordPress

---

**⭐ Si este proyecto te resulta útil, por favor considera darle una estrella en GitHub**
