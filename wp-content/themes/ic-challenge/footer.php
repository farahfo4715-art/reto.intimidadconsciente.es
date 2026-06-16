<?php
/**
 * El footer del tema.
 *
 * @package IC_Challenge
 */
?>
	<footer id="colophon" class="site-footer">
		<div class="ic-container site-info">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<?php bloginfo( 'name' ); ?>
				&mdash;
				<?php esc_html_e( 'Todos los derechos reservados', 'ic-challenge' ); ?>
			</p>

			<nav class="footer-links">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => icc_footer_menu_location(),
						'menu_id'        => 'footer-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
