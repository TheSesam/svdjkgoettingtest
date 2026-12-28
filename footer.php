<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="container footer-inner">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		<p><?php esc_html_e( 'Erstellt mit WordPress.', 'beispielseite' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
