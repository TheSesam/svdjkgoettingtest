<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function beispielseite_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	register_nav_menus(
		array(
			'primary' => __( 'Hauptmenü', 'beispielseite' ),
		)
	);
}
add_action( 'after_setup_theme', 'beispielseite_setup' );

function beispielseite_assets() {
	wp_enqueue_style(
		'beispielseite-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'beispielseite_assets' );

function beispielseite_menu_fallback() {
	echo '<ul id="primary-menu" class="primary-menu">';
	wp_list_pages( array( 'title_li' => '' ) );
	echo '</ul>';
}

function beispielseite_create_example_pages() {
	$pages = array(
		'ueber-uns' => array(
			'post_title'   => __( 'Über uns', 'beispielseite' ),
			'post_content' => __( 'Dies ist die Beispielseite „Über uns“. Ersetzen Sie diesen Text über den WordPress-Editor durch Ihre eigenen Inhalte.', 'beispielseite' ),
		),
		'kontakt'   => array(
			'post_title'   => __( 'Kontakt', 'beispielseite' ),
			'post_content' => __( 'Dies ist die Beispielseite „Kontakt“. Ergänzen Sie hier Ihre Kontaktdaten oder binden Sie ein Kontaktformular ein.', 'beispielseite' ),
		),
	);

	foreach ( $pages as $slug => $page ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		wp_insert_post(
			array(
				'post_title'   => $page['post_title'],
				'post_name'    => $slug,
				'post_content' => $page['post_content'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
	}
}
add_action( 'after_switch_theme', 'beispielseite_create_example_pages' );
