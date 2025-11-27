# Smart Banner - Plugin de WordPress

Plugin para mostrar banners inteligentes y personalizables en tu sitio WordPress.

## Descripción

Smart Banner es un plugin ligero y fácil de usar que te permite mostrar banners personalizables en tu sitio web de WordPress. Ideal para anuncios, avisos importantes, promociones o cualquier mensaje que quieras destacar.

## Características

- ✅ Banner totalmente personalizable
- ✅ Posicionamiento superior o inferior
- ✅ Colores personalizables (fondo y texto)
- ✅ Botón de cerrar opcional
- ✅ Auto-ocultado configurable
- ✅ Botón de acción con URL personalizable
- ✅ Diseño responsive
- ✅ Animaciones suaves
- ✅ Cookie para recordar si el usuario cerró el banner
- ✅ Interfaz de administración intuitiva

## Instalación

### Método 1: Instalación Manual

1. Descarga el plugin y descomprímelo
2. Sube la carpeta `smart-banner` al directorio `/wp-content/plugins/`
3. Activa el plugin desde el menú 'Plugins' en WordPress
4. Ve a 'Smart Banner' en el menú de administración para configurarlo

### Método 2: Desde el panel de WordPress

1. Ve a 'Plugins' > 'Añadir nuevo'
2. Busca 'Smart Banner'
3. Haz clic en 'Instalar ahora'
4. Activa el plugin
5. Ve a 'Smart Banner' en el menú de administración para configurarlo

## Configuración

Una vez activado el plugin, encontrarás un nuevo menú llamado "Smart Banner" en tu panel de administración de WordPress.

### Opciones disponibles:

1. **Activar Banner**: Activa o desactiva el banner en tu sitio
2. **Texto del Banner**: El mensaje que se mostrará
3. **Posición del Banner**: Superior o inferior de la página
4. **Color de Fondo**: Color de fondo del banner
5. **Color de Texto**: Color del texto del banner
6. **Botón de Cerrar**: Permite a los usuarios cerrar el banner
7. **Auto-ocultar**: Ocultar automáticamente después de un tiempo
8. **Tiempo de Auto-ocultado**: Duración en milisegundos antes de ocultar
9. **Mostrar Botón de Acción**: Añade un botón con enlace
10. **Texto del Botón**: Texto que aparecerá en el botón
11. **URL del Botón**: Enlace al que redirige el botón

## Uso

1. Activa el plugin
2. Ve a 'Smart Banner' en el menú de administración
3. Configura las opciones según tus necesidades
4. Marca la casilla "Activar Banner"
5. Guarda los cambios
6. Visita tu sitio para ver el banner en acción

## Requisitos

- WordPress 5.0 o superior
- PHP 7.2 o superior

## Estructura del Plugin

```
smart-banner/
├── admin/
│   ├── class-smart-banner-admin.php
│   └── views/
│       └── admin-settings.php
├── assets/
│   ├── css/
│   │   ├── admin.css
│   │   └── public.css
│   └── js/
│       ├── admin.js
│       └── public.js
├── includes/
│   ├── class-smart-banner.php
│   └── class-smart-banner-settings.php
├── public/
│   └── class-smart-banner-public.php
├── smart-banner.php
├── uninstall.php
└── README.md
```

## Preguntas Frecuentes

### ¿El banner es responsive?

Sí, el banner se adapta automáticamente a diferentes tamaños de pantalla.

### ¿Puedo personalizar los colores?

Sí, puedes personalizar tanto el color de fondo como el color del texto usando el selector de color en la configuración.

### ¿El banner recordará si el usuario lo cerró?

Sí, usa una cookie que expira en 24 horas para recordar si el usuario cerró el banner.

### ¿Puedo añadir un botón con enlace?

Sí, puedes activar la opción "Mostrar Botón de Acción" y configurar el texto y URL del botón.

### ¿Cómo desinstalo el plugin?

Simplemente desactiva y elimina el plugin desde el panel de WordPress. Todas las configuraciones se eliminarán automáticamente.

## Soporte

Si encuentras algún problema o tienes alguna sugerencia, por favor contáctanos.

## Changelog

### Versión 1.0.0
- Lanzamiento inicial del plugin
- Sistema de configuración completo
- Banner personalizable con múltiples opciones
- Diseño responsive
- Animaciones CSS
- Sistema de cookies para recordar estado

## Licencia

Este plugin está licenciado bajo GPL v2 o posterior.

## Créditos

Desarrollado con ❤️ para WordPress
