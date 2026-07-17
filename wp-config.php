<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'demo_gatewayservice' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'Softweb#123' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3308' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'D(o~c7)QdSl-v<8?@QTYFa8g>`7!$,EU5% f99e+B%qc=v&;Xap*5?gO4FgAVfVH' );
define( 'SECURE_AUTH_KEY',  'wEO:L+d3,{skL2) =^7*M.r`gB<0G^8&qZbcqEBrl@x;^ y^>_v%c!.w)12]:Xv%' );
define( 'LOGGED_IN_KEY',    '+F}fgpSpu;:P5[I|;_O=uJU8#=w;;OojfCz!^0x`^h/zV ~ k.xVYbk.WAsjLK9D' );
define( 'NONCE_KEY',        '!d+fR#e4!?W1%s8qhrD.<Tu/GFFUv[vc^q&`0P<4po}n~K+5J{}TxgnRI}|YR[Vr' );
define( 'AUTH_SALT',        'TU7b_92rQhXDYL21 .3*7X6xIp=Lylmg;~y(a@DJBw>0?vc:L<v@(CPo>Nx>OrLB' );
define( 'SECURE_AUTH_SALT', 'L^Giu23ssZy^hc4%; 690>{16r#PZ^N{-HM4jD!:l/BJ.:I29#TTc|Tl9w$=%,pj' );
define( 'LOGGED_IN_SALT',   'hvQGP!)KaNxr~4575)!t5*O7VY^!tI/NV8eD5N|awj$bOQ28%EB{Ot[YV,!,x]hW' );
define( 'NONCE_SALT',       'aqRZruH|T~.YlB!@U_ybn8~x,Bj<IvLh~E:O+JoL|!J>:$#_~tmzT~$uE3:zj_eX' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_ENV', 'local' );
define( 'WP_DEBUG', false );
// define( 'WP_DEBUG_LOG', true );
// define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
