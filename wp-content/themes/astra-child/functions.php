<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme Constants
 */
define( 'ASTRA_CHILD_VERSION', '1.0.0' );
define( 'ASTRA_CHILD_PATH', get_stylesheet_directory() );
define( 'ASTRA_CHILD_URI', get_stylesheet_directory_uri() );

/**
 * Includes
 */
require_once ASTRA_CHILD_PATH . '/inc/enqueue.php';
require_once ASTRA_CHILD_PATH . '/inc/theme-setup.php';
require_once ASTRA_CHILD_PATH . '/inc/custom-functions.php';
require_once ASTRA_CHILD_PATH . '/inc/admin/memorial-admin-filter.php';
require_once ASTRA_CHILD_PATH . '/inc/contact-form/contact-form-shortcodes.php';