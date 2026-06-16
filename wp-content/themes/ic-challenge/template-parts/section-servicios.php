<?php
/**
 * Sección: Servicios (#servicios) — CPT `servicio`
 *
 * @package IC_Challenge
 */
?>
<section id="servicios" class="ic-section ic-servicios">
	<div class="ic-container">
		<h2><?php esc_html_e( 'Servicios', 'ic-challenge' ); ?></h2>

		<div class="ic-grid">
			<?php
			$ic_servicios = new WP_Query(
				array(
					'post_type'      => 'servicio',
					'posts_per_page' => -1,
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
				)
			);

			if ( $ic_servicios->have_posts() ) :
				while ( $ic_servicios->have_posts() ) :
					$ic_servicios->the_post();
					get_template_part( 'template-parts/card', 'servicio' );
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p class="ic-placeholder">
					<?php esc_html_e( '[Servicios] Aún no hay entradas — añade desde wp-admin → Servicios', 'ic-challenge' ); ?>
				</p>
				<?php
			endif;
			?>
		</div>
	</div>
</section>
