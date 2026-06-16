<?php
/**
 * Sección: Proyectos (#proyectos) — CPT `proyecto`
 *
 * @package IC_Challenge
 */
?>
<section id="proyectos" class="ic-section ic-proyectos">
	<div class="ic-container">
		<h2><?php esc_html_e( 'Proyectos', 'ic-challenge' ); ?></h2>

		<div class="ic-grid">
			<?php
			$ic_proyectos = new WP_Query(
				array(
					'post_type'      => 'proyecto',
					'posts_per_page' => -1,
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
				)
			);

			if ( $ic_proyectos->have_posts() ) :
				while ( $ic_proyectos->have_posts() ) :
					$ic_proyectos->the_post();
					get_template_part( 'template-parts/card', 'proyecto' );
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p class="ic-placeholder">
					<?php esc_html_e( '[Proyectos] Aún no hay entradas — añade desde wp-admin → Proyectos', 'ic-challenge' ); ?>
				</p>
				<?php
			endif;
			?>
		</div>
	</div>
</section>
