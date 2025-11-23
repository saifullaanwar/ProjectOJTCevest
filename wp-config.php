<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'slf_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '12345' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'Xz/LKt{AqL;9}(g1t%-O*0|K(9Y(oy5T08`?,T82.s879804+E:V,N[DD=;@[k4#' );
define( 'SECURE_AUTH_KEY',   't$Y>o@XP}7])%ih.qL?kB&]I2rLPwH|,OG!Nh1a5AeEIv%0N6ddu,?v(fw`%zS?+' );
define( 'LOGGED_IN_KEY',     '(ElDFR#(oy~l$Aj{_U80D}p2%/>h_Z$((.Hv~?iPOi{+@]BNOly=}3ky5YN)mhsa' );
define( 'NONCE_KEY',         'T:F-kflfw.Tk$1)1S`BoB:R)IK+zl&Ng?j}gYD({nZek1YH}gExQ5H~wmd9|$~~o' );
define( 'AUTH_SALT',         '^Z@ts6~[<m-+gfw(~JSeG_:T_e~3lu%soU?l#r_a[ABbOkC_]WSLm_jI>I=3TyN:' );
define( 'SECURE_AUTH_SALT',  '.)}^ule-]pfm6K/5vzj;+u@@8T^a~=7%.#5LZtv@MRvhk|W~*&XdC1t|p.]KuPNv' );
define( 'LOGGED_IN_SALT',    'MvlZ?CQlJB%_ozIZ,uFQ$h@Mvmr38w}MG+Jg&ZJIy_~BSN5(}-~?lt/!{%Tm?k:O' );
define( 'NONCE_SALT',        'P`.r$1+Um@s9GSGMk3W+p?p^Q)r:o(y|!6:/fN]vh(;Yg:u0x4<Z&DiG|4!_:SU-' );
define( 'WP_CACHE_KEY_SALT', '{6(/P-IO MhR5|wHK( |<^Xl{!bshQi_0#<P@}=E/^$P4nym:9_LPm7+DHamIyHP' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
