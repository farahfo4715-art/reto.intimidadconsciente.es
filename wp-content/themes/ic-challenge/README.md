# IC Challenge — Theme WordPress (Underscores)

Tema desarrollado para el reto técnico de Studio60. Basado en la estructura
de **Underscores (_s)**, simplificado para un sitio one-page (sin blog,
sin búsqueda, sin comentarios anidados).

## Estructura

```
ic-challenge/
├── style.css              → theme header + design tokens + estilos base
├── functions.php          → setup, menús, enqueue, hooks de integración
├── header.php              → branding + menú de anclas + selector idioma
├── footer.php              → footer + menú legal
├── index.php               → fallback genérico
├── front-page.php          → ensamblaje del one-page
├── js/
│   └── navigation.js        → toggle del menú móvil
└── template-parts/
    ├── section-hero.php
    ├── section-servicios.php
    ├── section-proyectos.php
    ├── section-sobre.php
    └── section-contacto.php
```

## Decisiones técnicas

- **Sin sass/build (webpack/npm)**: se usa CSS plano con variables (`:root`)
  para simplificar el deploy vía SSH/FTP sin pasos de compilación.
- **Sin `single.php`, `archive.php`, `comments.php`, `search.php`**: el sitio
  es one-page y no expone contenido tipo blog; se mantiene `index.php` como
  fallback mínimo por compatibilidad con WordPress core.
- **Diseño**: paleta y tipografías heredadas de la identidad de marca
  *Intimidad Consciente* (fondo `#080808`, acento `#cc0000`,
  Oswald / Playfair Display / Lato).

## Estado de las secciones (placeholders)

Cada `template-parts/section-*.php` contiene un placeholder visual
(`.ic-placeholder`) y el código de consulta comentado, listo para
activarse en los siguientes puntos del plan:

| Sección    | Pendiente de |
|------------|--------------|
| Hero       | Punto 5 (contenido ES/EN + imagen) |
| Servicios  | Puntos 3-4 (CPT `servicio`) + Punto 5 |
| Proyectos  | Puntos 3-4 (CPT `proyecto`) + Punto 5 |
| Sobre      | Punto 3 (ACF "Sobre nosotros") + Punto 5 |
| Contacto   | Punto 6 (formulario WPForms → Gravity Forms) |

## Multilingüe (Polylang → WPML)

El theme no contiene textos hardcodeados sin `__()`/`esc_html_e()`.
`icc_language_switcher()` en `functions.php` imprime el selector de
Polylang si está activo, sin romper el header si todavía no lo está
(Punto 6).
