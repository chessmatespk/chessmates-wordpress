<?php
/**
 * Chess Mates Club Theme functions and definitions
 *
 * @package ChessMates
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme setup
 */
function chessmates_setup() {
	// Add support for block styles
	add_theme_support( 'wp-block-styles' );

	// Enqueue editor styles
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'chessmates_setup' );

/**
 * Enqueue theme styles
 */
function chessmates_styles() {
	// Enqueue theme stylesheet
	wp_enqueue_style(
		'chessmates-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	// Enqueue custom styles
	wp_enqueue_style(
		'chessmates-custom',
		get_template_directory_uri() . '/assets/css/custom.css',
		array( 'chessmates-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'chessmates_styles' );

/**
 * Enqueue block editor assets
 */
function chessmates_editor_styles() {
	wp_enqueue_style(
		'chessmates-editor-style',
		get_template_directory_uri() . '/assets/css/custom.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_editor_assets', 'chessmates_editor_styles' );

/**
 * Register block pattern categories
 */
function chessmates_register_block_pattern_categories() {
	register_block_pattern_category(
		'chessmates',
		array(
			'label' => __( 'Chess Mates', 'chessmates' ),
		)
	);
}
add_action( 'init', 'chessmates_register_block_pattern_categories' );
