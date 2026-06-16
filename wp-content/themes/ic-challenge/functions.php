<?php
/**
 * IC Challenge — funciones y configuración del tema
 *
 * Theme child de Underscores (_s) creado para el reto técnico de Studio60.
 * Marca: Intimidad Consciente / Despertando Pasiones Ardientes.
 *
 * @package IC_Challenge
 */

if ( ! defined( '_S_VERSION' ) ) {
	define( '_S_VERSION', '1.0.2' );
}

/**
 * Configuración base del tema.
 */
function icc_setup() {
	load_theme_textdomain( 'ic-challenge', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary-es' => __( 'Menú principal ES (anclas)', 'ic-challenge' ),
			'primary-en' => __( 'Main menu EN (anchors)', 'ic-challenge' ),
			'footer-es'  => __( 'Menú del footer ES', 'ic-challenge' ),
			'footer-en'  => __( 'Footer menu EN', 'ic-challenge' ),
		)
	);
}
add_action( 'after_setup_theme', 'icc_setup' );

/**
 * Encolar estilos y scripts.
 */
function icc_scripts() {
	wp_enqueue_style( 'ic-challenge-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'ic-challenge-style', 'rtl', 'replace' );

	wp_enqueue_style(
		'ic-challenge-fonts',
		'https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;700&family=Playfair+Display:ital,wght@0,600;1,500&family=Lato:wght@300;400;700&display=swap',
		array(),
		null
	);

	wp_enqueue_script(
		'ic-challenge-navigation',
		get_template_directory_uri() . '/js/navigation.js',
		array(),
		_S_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'icc_scripts' );

/**
 * Limpieza: este es un one-page, no necesitamos generator tag ni emojis extra.
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Punto 3 — ACF: grupos "Opciones del sitio" y "Sobre nosotros".
 */
require get_template_directory() . '/inc/acf-fields.php';

/**
 * Punto 4 — CPTs "servicio" y "proyecto" + sus campos ACF de imagen.
 */
require get_template_directory() . '/inc/cpt-servicios.php';
require get_template_directory() . '/inc/cpt-proyectos.php';
require get_template_directory() . '/inc/acf-cpt-fields.php';

/**
 * Devuelve la localización del menú principal según el idioma activo.
 */
function icc_primary_menu_location() {
	if ( function_exists( 'pll_current_language' ) && 'en' === pll_current_language() ) {
		return 'primary-en';
	}
	return 'primary-es';
}

/**
 * Devuelve la localización del menú del footer según el idioma activo.
 */
function icc_footer_menu_location() {
	if ( function_exists( 'pll_current_language' ) && 'en' === pll_current_language() ) {
		return 'footer-en';
	}
	return 'footer-es';
}

/**
 * Selector de idioma (Polylang).
 *
 * Imprime el switcher si Polylang está activo. Si todavía no se ha
 * instalado (pendiente del Punto 6), no rompe el header: simplemente
 * no imprime nada.
 */
function icc_language_switcher() {
	if ( function_exists( 'pll_the_languages' ) ) {
		pll_the_languages(
			array(
				'show_flags'       => 0,
				'show_names'       => 1,
				'display_names_as' => 'slug',
				'force_home'       => 0,
			)
		);
	}
}

/**
 * Puntos de integración pendientes (no eliminar)
 * -----------------------------------------------
 *
 * Punto 6 — Formulario de contacto (WPForms Lite → Gravity Forms).
 * El shortcode se insertará directamente en template-parts/section-contacto.php
 */
