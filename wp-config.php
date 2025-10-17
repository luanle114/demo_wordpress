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
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         '9]`7R!PFD>^M]T}yq/.?(E)8H9g%_J1Udh|n6 CT:%3=MC1WYUwS4W`--mMp YzV' );
define( 'SECURE_AUTH_KEY',  '}0yg(1GcE{Tv{o`FvP3OLe2$/.dcHg(olt^Krd7<HL^CaQ/f8~0u.<O82|7KI(DV' );
define( 'LOGGED_IN_KEY',    ',pS=UV|y*#G^lzVl7>l&vG0w@+bbW:|hL&AmYMjLht(~g#c?xqbc=PZ~pfr<OtcP' );
define( 'NONCE_KEY',        'z9.7<gaE`t[yhn-+ 0i4mR>tgR($-.rH?ptJ->q{Yk}cU!^Pm,CYus^!*&Pd?X4Z' );
define( 'AUTH_SALT',        '99/J gB?BIr#s`+.8~YRh&3+t}ZB2H(IQ&enh+bXc}]Vehya%e^@sdOL;<k#P~zy' );
define( 'SECURE_AUTH_SALT', '33f<`i=T2;Aa7D>FHvrSTtC6!D3CEF?oBN?;zEC%(#rDzb]kGGv`LA=7dzk]Er%G' );
define( 'LOGGED_IN_SALT',   'I|{<CtVc/[x<=;Nh[Cp[#J~+pk{.W@G>T?M>e@LGTCBUM,,u%BYW|)R+vNeay.p>' );
define( 'NONCE_SALT',       'KNGpopM*i+gN<7cUXu-Ji[]3e:#,WfgN|r%8hl*}y<c+}]]N70b3BLXM++@^Fz[P' );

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
