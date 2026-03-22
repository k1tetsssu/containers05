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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',         'ZMZS;C|c)`Wc*N6}M%lg.861Kz@MwSnV*#J796TN,X<Hlif&NuY6B)7IOOZ+RzXW' );
define( 'SECURE_AUTH_KEY',  '8 N[y>*MbVA7F.2))JK qx|~82;5T[Hsj~jJ(?,2B]ikDT!]@rg(oM}K/sL}uJ:7' );
define( 'LOGGED_IN_KEY',    'cUh[|`sZVa~H&vcO18$`&Dx]PU6nT:thb}&<+$orzqmZ$mJ/p#.;IlJ}>}-xJ^lX' );
define( 'NONCE_KEY',        'I7u #K&*MZ5(d~1{NRz:W 8m6147; KsCHj2Z[.BWw(u/Wv}upGpg$m_#M/n4~h ' );
define( 'AUTH_SALT',        '7s_YkrCev~pGhd!PATss~]6tL|[C#S9 o*xPSKN5E<-/Txr!7Sk3ud:)d>?KXDm:' );
define( 'SECURE_AUTH_SALT', '}*0|HJ%OP/t1WG%]Wn#^85{py%7+raB6<j>v^~.,X5?M^4> 0{{Z7gN$IQ_c1&S=' );
define( 'LOGGED_IN_SALT',   'Rvs|ccOS%o2]i5@peaPNfI[_$qrjIdNHJCLyX})wT,w=Efg;jxG>Xj;KV|)bfl^p' );
define( 'NONCE_SALT',       '|9fi_WR9m8DmGMO.pYMfos$v373!5/8[0?0aQzX-*4XP@:bwweZdl@ YX1deY^`V' );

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
