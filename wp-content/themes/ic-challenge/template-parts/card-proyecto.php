<?php
/**
 * Card: Proyecto
 *
 * @package IC_Challenge
 */

$imagen_resultado = get_field( 'imagen_resultado' );
?>
<article <?php post_class( 'ic-card' ); ?>>
	<?php if ( $imagen_resultado ) : ?>
		<div class="ic-card__imagen">
			<img src="<?php echo esc_url( $imagen_resultado['url'] ); ?>" alt="<?php echo esc_attr( $imagen_resultado['alt'] ); ?>">
		</div>
	<?php endif; ?>
	<h3 class="ic-card__titulo"><?php the_title(); ?></h3>
	<div class="ic-card__texto"><?php the_content(); ?></div>
</article>
