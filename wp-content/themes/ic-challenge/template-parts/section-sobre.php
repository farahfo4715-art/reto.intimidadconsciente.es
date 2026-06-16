<?php
/**
 * Sección: Sobre nosotros (#sobre)
 *
 * Campos ACF `about_titulo`, `about_texto` y `foto_autor` asignados
 * a la página de inicio (group_sobre_nosotros, inc/acf-fields.php).
 *
 * @package IC_Challenge
 */

$about_titulo = get_field( 'about_titulo' );
$about_texto  = get_field( 'about_texto' );
$foto_autor   = get_field( 'foto_autor' );
?>
<section id="sobre" class="ic-section ic-sobre">
	<div class="ic-container">

		<?php if ( $about_titulo ) : ?>
			<h2><?php echo esc_html( $about_titulo ); ?></h2>
		<?php else : ?>
			<h2><?php esc_html_e( 'Sobre nosotros', 'ic-challenge' ); ?></h2>
		<?php endif; ?>

		<div class="ic-sobre__contenido">
			<div class="ic-sobre__texto">
				<?php if ( $about_texto ) : ?>
					<p><?php echo esc_html( $about_texto ); ?></p>
				<?php else : ?>
					<p class="ic-placeholder">
						<?php esc_html_e( '[Sobre nosotros] Texto — pendiente Punto 5', 'ic-challenge' ); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( $foto_autor ) : ?>
				<div class="ic-sobre__foto">
					<img src="<?php echo esc_url( $foto_autor['url'] ); ?>" alt="<?php echo esc_attr( $foto_autor['alt'] ); ?>">
				</div>
			<?php endif; ?>
		</div>

	</div>
</section>
