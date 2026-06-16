<?php
/**
 * CPT: Servicio — Punto 4
 *
 * @package IC_Challenge
 */

function icc_register_cpt_servicio() {
	$labels = array(
		'name'          => __( 'Servicios', 'ic-challenge' ),
		'singular_name' => __( 'Servicio', 'ic-challenge' ),
		'add_new'       => __( 'Añadir servicio', 'ic-challenge' ),
		'add_new_item'  => __( 'Añadir nuevo servicio', 'ic-challenge' ),
		'edit_item'     => __( 'Editar servicio', 'ic-challenge' ),
		'new_item'      => __( 'Nuevo servicio', 'ic-challenge' ),
		'view_item'     => __( 'Ver servicio', 'ic-challenge' ),
		'search_items'  => __( 'Buscar servicios', 'ic-challenge' ),
		'not_found'     => __( 'No se encontraron servicios', 'ic-challenge' ),
		'menu_name'     => __( 'Servicios', 'ic-challenge' ),
	);

	register_post_type(
		'servicio',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => false,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-star-filled',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'servicios' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'icc_register_cpt_servicio' );
