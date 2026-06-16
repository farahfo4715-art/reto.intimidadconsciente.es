<?php
/**
 * Campos ACF para los CPT — Punto 4
 *
 * @package IC_Challenge
 */

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

acf_add_local_field_group(
	array(
		'key'      => 'group_servicio_icono',
		'title'    => 'Servicio — Icono',
		'fields'   => array(
			array(
				'key'           => 'field_servicio_icono',
				'label'         => 'Icono',
				'name'          => 'icono',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'servicio',
				),
			),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_proyecto_imagen',
		'title'    => 'Proyecto — Imagen del resultado',
		'fields'   => array(
			array(
				'key'           => 'field_proyecto_imagen',
				'label'         => 'Imagen del resultado',
				'name'          => 'imagen_resultado',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'proyecto',
				),
			),
		),
	)
);
