<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Zum Inhalt springen', 'beispielseite' ); ?></a>
<header class="site-header">
	<div class="container header-inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				<?php $beispielseite_description = get_bloginfo( 'description', 'display' ); ?>
				<?php if ( $beispielseite_description ) : ?>
					<p class="site-description"><?php echo esc_html( $beispielseite_description ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<nav class="main-navigation" aria-label="<?php esc_attr_e( 'Hauptmenü', 'beispielseite' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'beispielseite_menu_fallback',
				)
			);
			?>
		</nav>
	</div>
</header>
