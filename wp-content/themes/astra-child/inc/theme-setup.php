<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function astra_child_theme_setup() {

	load_child_theme_textdomain(
		'astra-child',
		get_stylesheet_directory() . '/languages'
	);

	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails' );

	add_theme_support( 'menus' );

}
add_action( 'after_setup_theme', 'astra_child_theme_setup' );