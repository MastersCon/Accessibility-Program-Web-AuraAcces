# Guía de Instalación para Profesionales

AuraAccess está diseñado para integrarse fácilmente en proyectos modernos de Laravel con Tailwind CSS y Alpine.js. Sigue estos pasos para una instalación profunda:

## 1. Copiar Activos
Copia los archivos de la carpeta `src/` a la estructura de tu proyecto:
- `aura-access.js` -> `resources/js/aura-access.js`
- `aura-access.css` -> `resources/css/aura-access.css`
- `aura-access.blade.php` -> `resources/views/components/aura-access.blade.php`

## 2. Registrar en el Layout
Importa los activos en tu archivo de layout principal (ej. `app.blade.php` o `public.blade.php`):

```html
<head>
    <!-- Tus estilos -->
    @vite(['resources/css/app.css', 'resources/css/aura-access.css'])
</head>

<body 
    x-data="accessibilitySystem" 
    @click="announceElement($event)"
    @mousemove.window="trackGuide($event)"
    :style="'--acc-font-scale: ' + settings.fontScale"
    :class="{ 
        'acc-big-cursor': settings.bigCursor, 
        'acc-stop-animations': settings.stopAnimations 
    }"
>
    <!-- EL WRAPPER ES OBLIGATORIO para evitar bugs de layout con filtros CSS -->
    <div id="app-viewport" :class="{
        'acc-underline-links': settings.underlineLinks,
        'acc-grayscale': settings.grayscale,
        'acc-invert': settings.invert,
        'acc-high-contrast': settings.highContrast,
        'acc-readable-font': settings.readableFont,
        'acc-highlight-headings': settings.highlightHeadings,
        'acc-dyslexia-font': settings.dyslexiaFont
    }">
        {{ $slot }}
    </div>

    <x-aura-access />

    <!-- Tu JS -->
    @vite(['resources/js/app.js', 'resources/js/aura-access.js'])
</body>
```

## 3. Dependencias Requeridas
AuraAccess utiliza **Alpine.js 3+** y **Tailwind CSS**. Asegúrate de tenerlos instalados o cargados mediante CDN si prefieres no usar el compilador. También requiere los **Material Icons Round** para la interfaz.

```html
<link href="https://fonts.googleapis.com/css2?family=Material+Icons+Round" rel="stylesheet">
```

---
Desarrollado por **ArcadigHub**.
