<?php
/**
 * Plantilla principal (fallback).
 *
 * En este proyecto el contenido vive en front-page.php (one-page).
 * Este archivo solo cubre casos no contemplados (ej. vista previa).
 *
 * @package IC_Challenge
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="ic-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_title( '<h1>', '</h1>' );
				the_content();
			endwhile;
		else :
			esc_html_e( 'No se encontró contenido.', 'ic-challenge' );
		endif;
		?>
	</div>
</main>

<?php
get_footer();
