<?php
/**
 * Grupos de campos ACF — Punto 3 (corregido)
 *
 * ACF Free no incluye Options Pages (eso es ACF PRO). Los campos del
 * Hero y de "Sobre nosotros" se asignan a la página de inicio (front
 * page) como dos grupos de campos independientes.
 *
 * @package IC_Challenge
 */

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return; // ACF no está activo todavía.
}

/**
 * Grupo: Hero (página de inicio)
 */
acf_add_local_field_group(
	array(
		'key'        => 'group_hero',
		'title'      => 'Hero — Página de inicio',
		'fields'     => array(
			array(
				'key'   => 'field_hero_titulo',
				'label' => 'Título del Hero',
				'name'  => 'hero_titulo',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_hero_texto',
				'label' => 'Texto del Hero',
				'name'  => 'hero_texto',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_hero_boton_texto',
				'label' => 'Texto del botón',
				'name'  => 'hero_boton_texto',
				'type'  => 'text',
			),
			array(
				'key'         => 'field_hero_boton_url',
				'label'       => 'URL del botón (ancla o enlace)',
				'name'        => 'hero_boton_url',
				'type'        => 'text',
				'placeholder' => '#servicios',
			),
			array(
				'key'           => 'field_hero_imagen',
				'label'         => 'Imagen del Hero',
				'name'          => 'hero_imagen',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
			),
		),
		'location'   => array(
			array(
				array(
					'param'    => 'page_type',
					'operator' => '==',
					'value'    => 'front_page',
				),
			),
		),
		'menu_order' => 0,
	)
);

/**
 * Grupo: Sobre nosotros (página de inicio)
 */
acf_add_local_field_group(
	array(
		'key'        => 'group_sobre_nosotros',
		'title'      => 'Sobre nosotros',
		'fields'     => array(
			array(
				'key'   => 'field_about_titulo',
				'label' => 'Título',
				'name'  => 'about_titulo',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_about_texto',
				'label' => 'Texto',
				'name'  => 'about_texto',
				'type'  => 'textarea',
				'rows'  => 5,
			),
			array(
				'key'           => 'field_foto_autor',
				'label'         => 'Foto del autor',
				'name'          => 'foto_autor',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
			),
		),
		'location'   => array(
			array(
				array(
					'param'    => 'page_type',
					'operator' => '==',
					'value'    => 'front_page',
				),
			),
		),
		'menu_order' => 1,
	)
);
