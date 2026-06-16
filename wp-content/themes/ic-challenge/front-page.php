<?php
/**
 * Página de inicio — estructura one-page.
 *
 * Ensambla las secciones en orden. El contenido real de cada sección
 * se completa en los Puntos 3-5 (ACF, CPTs, maquetación).
 *
 * @package IC_Challenge
 */

get_header();
?>

<main id="primary" class="site-main one-page">

	<?php get_template_part( 'template-parts/section', 'hero' ); ?>
	<?php get_template_part( 'template-parts/section', 'servicios' ); ?>
	<?php get_template_part( 'template-parts/section', 'proyectos' ); ?>
	<?php get_template_part( 'template-parts/section', 'sobre' ); ?>
	<?php get_template_part( 'template-parts/section', 'contacto' ); ?>

</main>

<?php
get_footer();
