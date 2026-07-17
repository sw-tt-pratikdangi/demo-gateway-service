<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package gateway_service
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'gateway-service' ); ?></a>

	
	<header class="gateway-header">
    <a href="index.html" class="gateway-header__logo">
      <span class="gateway-header__logo-paw">🐾</span>
      <span>
        <span class="gateway-header__logo-text">Gateway</span>
        <span class="gateway-header__logo-tagline">Built on Trust</span>
      </span>
    </a>

    <nav class="gateway-header__nav">
		<?php
			wp_nav_menu(
				array(
					//'theme_location' => 'Header Primary Menu',
					'menu_id'        => 'primary-menu',
					'menu_class' => 'gateway-header__nav'
				)
			);
			?>
      <!-- <a href="pages/for-pet-parents.html">For Pet Parents</a>
      <a href="pages/for-veterinary-teams.html">For Veterinary Teams</a>
      <a href="pages/the-gold-standard.html">The Gold Standard</a>
      <a href="pages/about-gateway.html">About Gateway</a>
      <a href="pages/location-search.html" class="gateway-header__cta">Find a Location</a> -->
    </nav>

    <div class="gateway-header__utility">
      <a href="pages/contact-us.html">Contact Us</a>
      <a href="pages/careers.html">Careers</a>
      <span style="color: var(--color-text-light); font-size: var(--font-size-sm); opacity: 0.85;">English &gt;</span>
      <a href="pages/external-portal.html">Clinic Login</a>
    </div>
  </header>
