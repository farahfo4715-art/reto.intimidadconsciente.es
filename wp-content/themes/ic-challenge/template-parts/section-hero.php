<?php
/**
 * Sección: Hero (#inicio)
 *
 * Contenido vía ACF (grupo "Hero — Página de inicio", asignado a front page).
 * Si el campo está vacío se muestra el placeholder para no romper el layout
 * mientras se completa el contenido real (Punto 5).
 *
 * @package IC_Challenge
 */

$hero_titulo      = get_field( 'hero_titulo' );
$hero_texto       = get_field( 'hero_texto' );
$hero_boton_texto = get_field( 'hero_boton_texto' );
$hero_boton_url   = get_field( 'hero_boton_url' );
$hero_imagen      = get_field( 'hero_imagen' );
?>
<section id="inicio" class="ic-section ic-hero">
	<div class="ic-container">
		<h1>
			<?php echo esc_html( $hero_titulo ? $hero_titulo : __( '[Hero] Título — pendiente Punto 5', 'ic-challenge' ) ); ?>
		</h1>
		<p>
			<?php echo esc_html( $hero_texto ? $hero_texto : __( '[Hero] Texto descriptivo — pendiente Punto 5', 'ic-challenge' ) ); ?>
		</p>
		<a class="ic-btn" href="<?php echo esc_url( $hero_boton_url ? $hero_boton_url : '#servicios' ); ?>">
			<?php echo esc_html( $hero_boton_texto ? $hero_boton_texto : __( '[Hero] Botón — pendiente Punto 5', 'ic-challenge' ) ); ?>
		</a>

		<?php if ( $hero_imagen ) : ?>
			<div class="ic-hero__imagen">
				<img src="<?php echo esc_url( $hero_imagen['url'] ); ?>" alt="<?php echo esc_attr( $hero_imagen['alt'] ); ?>">
			</div>
		<?php endif; ?>
	</div>
</section>
