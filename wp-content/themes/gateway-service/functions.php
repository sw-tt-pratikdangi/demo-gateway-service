<?php
/**
 * gateway service functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package gateway_service
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function gateway_service_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on gateway service, use a find and replace
		* to change 'gateway-service' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'gateway-service', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'gateway-service' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'gateway_service_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'gateway_service_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function gateway_service_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'gateway_service_content_width', 640 );
}
add_action( 'after_setup_theme', 'gateway_service_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function gateway_service_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'gateway-service' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'gateway-service' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'gateway_service_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function gateway_service_scripts() {
	//wp_enqueue_style( 'gateway-service-style', get_stylesheet_uri(), array(), _S_VERSION );
	
	wp_style_add_data( 'gateway-service-style', 'rtl', 'replace' );
	wp_enqueue_style( 'gateway-service-custom-componets-style', get_template_directory_uri(). '/css/components.css', array(), _S_VERSION );
	wp_enqueue_style( 'gateway-service-custom-style', get_template_directory_uri(). '/css/custom.css', array(), _S_VERSION );
	wp_enqueue_script( 'gateway-service-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'gateway_service_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

function gateway_brand_listing_shortcode() {

    $query = new WP_Query([
        'post_type'      => 'brands',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC'
    ]);

    ob_start();

    if ($query->have_posts()) :

        echo '<div class="brand-grid">';

        while ($query->have_posts()) :
            $query->the_post();

            $logo = get_field('brand_logo');
            $description = get_field('short_description');

            ?>

            <div class="brand-card">

                <?php if($logo): ?>
                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php the_title(); ?>">
                <?php endif; ?>

                <h3><?php the_title(); ?></h3>

                <p><?php echo esc_html($description); ?></p>

                <a href="<?php the_permalink(); ?>" class="brand-btn">
                    View Locations
                </a>

            </div>

            <?php

        endwhile;

        echo '</div>';

        wp_reset_postdata();

    endif;

    return ob_get_clean();
}

add_shortcode('brand_listing','gateway_brand_listing_shortcode');