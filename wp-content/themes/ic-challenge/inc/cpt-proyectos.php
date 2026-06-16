<?php
/**
 * CPT: Proyecto — Punto 4
 *
 * @package IC_Challenge
 */

function icc_register_cpt_proyecto() {
	$labels = array(
		'name'          => __( 'Proyectos', 'ic-challenge' ),
		'singular_name' => __( 'Proyecto', 'ic-challenge' ),
		'add_new'       => __( 'Añadir proyecto', 'ic-challenge' ),
		'add_new_item'  => __( 'Añadir nuevo proyecto', 'ic-challenge' ),
		'edit_item'     => __( 'Editar proyecto', 'ic-challenge' ),
		'new_item'      => __( 'Nuevo proyecto', 'ic-challenge' ),
		'view_item'     => __( 'Ver proyecto', 'ic-challenge' ),
		'search_items'  => __( 'Buscar proyectos', 'ic-challenge' ),
		'not_found'     => __( 'No se encontraron proyectos', 'ic-challenge' ),
		'menu_name'     => __( 'Proyectos', 'ic-challenge' ),
	);

	register_post_type(
		'proyecto',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => false,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-portfolio',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'proyectos' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'icc_register_cpt_proyecto' );
