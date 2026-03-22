<?php

/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

define('HELLO_ELEMENTOR_CHILD_VERSION', '2.0.0');

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function hello_elementor_child_scripts_styles()
{

	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		[
			'hello-elementor-theme-style',
		],
		HELLO_ELEMENTOR_CHILD_VERSION
	);
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_scripts_styles', 20);

function register_elementor_widgets()
{
	require_once get_stylesheet_directory() . '/elementor-widgets/init.php';
}
add_action('after_setup_theme', 'register_elementor_widgets');

function carousel_widget_assets()
{
	// Enqueue Slick Slider CSS
	wp_enqueue_style(
		'slick-css',
		'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
		array(),
		'1.8.1'
	);

	// Enqueue Slick Slider Theme CSS
	wp_enqueue_style(
		'slick-theme-css',
		'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
		array('slick-css'),
		'1.8.1'
	);

	// Enqueue carousel widget styles
	wp_enqueue_style(
		'carousel-widget-style', // Unique handle
		get_stylesheet_directory_uri() . '/elementor-widgets/assets/css/carousel-widget.css',
		array('slick-theme-css'),
		'1.0.0'
	);

	// Enqueue Slick Slider JS
	wp_enqueue_script(
		'slick-js',
		'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
		array('jquery'),
		'1.8.1',
		true
	);

	// Enqueue carousel widget script
	wp_enqueue_script(
		'carousel-widget-script', // Unique handle
		get_stylesheet_directory_uri() . '/elementor-widgets/assets/js/carousel-widget.js',
		array('jquery', 'slick-js'),
		'1.0.0',
		true
	);
}
add_action('wp_enqueue_scripts', 'carousel_widget_assets');
