<?php

if (! defined('ABSPATH')) {
	exit;
}

function astra_child_enqueue_assets()
{

	// Font Awesome
	wp_enqueue_style(
		'font-awesome-css',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
		array(),
		ASTRA_CHILD_VERSION
	);

	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_uri(),
		array('astra-theme-css'),
		ASTRA_CHILD_VERSION
	);

	wp_enqueue_style(
		'astra-child-custom',
		ASTRA_CHILD_URI . '/assets/css/custom.css',
		array(),
		ASTRA_CHILD_VERSION
	);

	wp_enqueue_script(
		'astra-child-script',
		ASTRA_CHILD_URI . '/assets/js/custom.js',
		array('jquery'),
		ASTRA_CHILD_VERSION,
		true
	);
	if (is_page(205)) {
		wp_enqueue_style(
			'gateway-memorial',
			ASTRA_CHILD_URI . '/assets/css/memorial.css',
			[],
			'1.0'
		);

		wp_enqueue_script(
			'gateway-memorial',
			ASTRA_CHILD_URI . '/assets/js/memorial.js',
			['jquery'],
			'1.0',
			true
		);

		wp_localize_script(
			'gateway-memorial',
			'memorial_ajax',
			[
				'ajax_url' => admin_url('admin-ajax.php'),
				'nonce'    => wp_create_nonce('memorial_nonce'),
			]
		);
	}
	if (is_singular('memorial')) {
		if (! is_singular('memorial')) {
			return;
		}
		wp_enqueue_style(
			'gateway-memorial-single',
			ASTRA_CHILD_URI . '/assets/css/memorial-single.css',
			[],
			'1.0'
		);
		wp_enqueue_style(
			'slick-css',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css'
		);

		wp_enqueue_style(
			'slick-theme',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css'
		);

		wp_enqueue_style(
			'memorial-slider-css',
			get_stylesheet_directory_uri() . '/assets/css/memorial-slider.css',
			array(),
			filemtime(get_stylesheet_directory() . '/assets/css/memorial-slider.css')
		);

		wp_enqueue_script(
			'jquery'
		);

		wp_enqueue_script(
			'slick-js',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
			array('jquery'),
			'1.8.1',
			true
		);

		wp_enqueue_script(
			'memorial-slider',
			get_stylesheet_directory_uri() . '/assets/js/memorial-slider.js',
			array('jquery', 'slick-js'),
			filemtime(get_stylesheet_directory() . '/assets/js/memorial-slider.js'),
			true
		);
	}
	if (is_page(22)) {
		wp_enqueue_style(
			'location-search',
			get_stylesheet_directory_uri() . '/assets/css/location-search.css',
			[],
			'1.0'
		);

		wp_enqueue_script(
			'location-search',
			get_stylesheet_directory_uri() . '/assets/js/location-search.js',
			['jquery'],
			'1.0',
			true
		);

		wp_localize_script(
			'location-search',
			'locationSearch',
			[
				'ajaxurl' => admin_url('admin-ajax.php'),
			]
		);
	}

}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_assets', 20);