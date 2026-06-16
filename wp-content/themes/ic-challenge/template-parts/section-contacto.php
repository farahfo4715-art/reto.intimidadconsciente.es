<?php
/**
 * Sección: Contacto (#contacto)
 *
 * Formulario WPForms Lite (→ Gravity Forms más adelante si llega la licencia).
 * Título bilingüe vía Polylang (pll_e) con fallback a esc_html_e.
 *
 * @package IC_Challenge
 */

$contacto_titulo = function_exists( 'pll__' )
	? pll__( '¿Tienes una pregunta? Escríbenos' )
	: __( '¿Tienes una pregunta? Escríbenos', 'ic-challenge' );
?>
<section id="contacto" class="ic-section ic-contacto">
	<div class="ic-container">
		<h2><?php echo esc_html( $contacto_titulo ); ?></h2>

		<div class="ic-contacto__form">
			<?php echo do_shortcode( '[wpforms id="73"]' ); ?>
		</div>
	</div>
</section>
