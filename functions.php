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
	$is_development = defined('WP_DEBUG') && WP_DEBUG;
	$theme_dir = get_stylesheet_directory_uri();
	$theme_path = get_stylesheet_directory();

	if ($is_development) {
		// Development: Serve from Vite dev server as ES module
		// Ensure jQuery is loaded first
		wp_enqueue_script('jquery');

		// Determine the dev server URL based on current site host
		$site_url = get_site_url();
		$parsed_url = wp_parse_url($site_url);
		$host = $parsed_url['host'] ?? 'codegear-task.local';

		// Vite dev server now runs on HTTPS (with @vitejs/plugin-basic-ssl)
		// This matches the WordPress site protocol
		$vite_url = 'https://' . $host . ':5173/src/js/carousel.js';

		// Register the script first
		wp_register_script(
			'carousel-widget-script',
			$vite_url,
			array('jquery'),
			null,
			false // Load in footer
		);

		// Add filter to mark this script as a module
		add_filter('script_loader_tag', function ($tag, $handle) {
			if ($handle === 'carousel-widget-script') {
				// Add type="module" attribute
				$tag = str_replace('<script', '<script type="module" defer', $tag);
			}
			return $tag;
		}, 10, 2);

		// Enqueue the script
		wp_enqueue_script('carousel-widget-script');
	} else {
		// Production: Read manifest for hashed assets
		$manifest_path = $theme_path . '/dist/manifest.json';

		if (!file_exists($manifest_path)) {
			// Fallback if manifest doesn't exist
			wp_enqueue_script(
				'carousel-widget-script',
				$theme_dir . '/dist/carousel.js',
				array('jquery'),
				HELLO_ELEMENTOR_CHILD_VERSION,
				true
			);
			wp_enqueue_style(
				'carousel-widget-style',
				$theme_dir . '/dist/carousel.css',
				array(),
				HELLO_ELEMENTOR_CHILD_VERSION
			);
			return;
		}

		$manifest = json_decode(file_get_contents($manifest_path), true);

		// Enqueue JS from manifest
		if (isset($manifest['src/js/carousel.js'])) {
			$js_entry = $manifest['src/js/carousel.js'];
			$js_file = $js_entry['file'];

			wp_enqueue_script(
				'carousel-widget-script',
				$theme_dir . '/dist/' . $js_file,
				array('jquery'),
				null,
				true
			);
		}

		// Enqueue CSS - Vite bundles CSS with the JS entry
		// Look for the compiled CSS file in the manifest
		if (isset($manifest['style.css'])) {
			$css_file = $manifest['style.css']['file'];
			wp_enqueue_style(
				'carousel-widget-style',
				$theme_dir . '/dist/' . $css_file
			);
		}
	}
}
add_action('wp_enqueue_scripts', 'carousel_widget_assets');
