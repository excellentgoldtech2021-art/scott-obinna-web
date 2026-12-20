<?php
/**
 * Scott Obinna Architectural Metal Works — Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function scott_obinna_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'scott-obinna-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'scott_obinna_theme_setup' );

function scott_obinna_enqueue_assets() {
	wp_enqueue_style(
		'scott-obinna-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'scott-obinna-style',
		get_stylesheet_uri(),
		array( 'scott-obinna-fonts' ),
		'1.0.0'
	);

	wp_enqueue_script(
		'scott-obinna-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		'1.0.0',
		true
	);

	wp_localize_script(
		'scott-obinna-main',
		'scottObinnaAjax',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'scott_obinna_form_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'scott_obinna_enqueue_assets' );

/**
 * Helper to get page URL by slug with clean fallback.
 */
function scott_obinna_page_url( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . $slug . '/' );
}
