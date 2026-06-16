# Reto Técnico Studio60 — Versión 1: WordPress

Mini-site one page bilingüe (ES/EN) desarrollado como reto técnico
previo al stage en Studio60.

## URL del sitio
https://reto.intimidadconsciente.es

## Stack técnico

| Componente | Tecnología |
|---|---|
| CMS | WordPress 7.0 |
| Tema base | Underscores (_s) — child theme: `ic-challenge` |
| Campos personalizados | Advanced Custom Fields (ACF) Free |
| Contenido dinámico | Custom Post Types: `servicio`, `proyecto` |
| Multilingüe | Polylang (ES principal / EN) |
| Formulario | WPForms Lite |
| Hosting | Hostinger (PHP 8.2, LiteSpeed) |
| Deploy | Git + GitHub webhook |

## Estructura del tema

```
wp-content/themes/ic-challenge/
├── functions.php                       # Bootstrap del tema, nav menus, locations bilingües
├── header.php
├── footer.php
├── front-page.php                      # Plantilla de la portada (one-page)
├── index.php
├── style.css                           # Hoja de estilos principal del tema
├── inc/
│   ├── acf-fields.php                  # Grupos ACF: Hero + Sobre nosotros (front_page)
│   ├── acf-cpt-fields.php              # Grupos ACF: icono (servicio) / imagen_resultado (proyecto)
│   ├── cpt-servicios.php               # Registro del CPT "servicio"
│   └── cpt-proyectos.php               # Registro del CPT "proyecto"
├── template-parts/
│   ├── section-hero.php
│   ├── section-sobre.php
│   ├── section-servicios.php
│   ├── section-proyectos.php
│   ├── section-contacto.php            # Shortcode de WPForms Lite
│   ├── card-servicio.php
│   └── card-proyecto.php
└── js/
    └── navigation.js
```

## Instalación

1. Clonar el repositorio
2. Instalar WordPress en el servidor
3. Copiar `wp-content/themes/ic-challenge/` al tema de WordPress
4. Instalar plugins: ACF, Polylang, WPForms Lite
5. Activar el tema `IC Challenge`
6. Configurar Polylang: idiomas ES (principal) + EN
7. Crear página "Inicio" (ES) y "Home" (EN) como portadas estáticas
8. Llenar campos ACF en las páginas de inicio (Hero + Sobre nosotros)
9. Crear 3 entradas de tipo "Servicio" y 3 de tipo "Proyecto" (ES + EN)
10. Configurar menús: "Menu Principal ES", "Main Menu EN", "Menu Footer ES", "Menu Footer EN"

## Deploy automático (webhook)

Cada `git push origin main` actualiza automáticamente el servidor
a través del webhook configurado en GitHub:
`https://reto.intimidadconsciente.es/deploy.php`

## Decisiones técnicas

- **Sin page builder**: todo el layout es HTML/CSS/PHP puro en el theme child
- **Mobile-first**: breakpoints en 480px, 768px y 1024px
- **Polylang Free vs WPML**: se usó Polylang (gratuito) con arquitectura
  compatible con WPML — el swap requiere solo cambiar el plugin
- **WPForms Lite vs Gravity Forms**: misma estrategia — campos idénticos,
  swap de plugin cuando llegue la licencia
- **ACF Options Page**: no disponible en ACF Free — campos del Hero
  asignados directamente a la front page (misma funcionalidad)
- **Menús Polylang-aware**: `icc_primary_menu_location()` e
  `icc_footer_menu_location()` en functions.php devuelven la ubicación
  correcta según `pll_current_language()`

## Autor
Farah — Stage Studio60, junio-agosto 2026
