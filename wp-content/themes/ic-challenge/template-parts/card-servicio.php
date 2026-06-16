<?php
/**
 * Card: Servicio
 *
 * @package IC_Challenge
 */

$icono = get_field( 'icono' );
?>
<article <?php post_class( 'ic-card' ); ?>>
	<?php if ( $icono ) : ?>
		<div class="ic-card__icono">
			<img src="<?php echo esc_url( $icono['url'] ); ?>" alt="<?php echo esc_attr( $icono['alt'] ); ?>">
		</div>
	<?php endif; ?>
	<h3 class="ic-card__titulo"><?php the_title(); ?></h3>
	<div class="ic-card__texto"><?php the_content(); ?></div>
</article>
