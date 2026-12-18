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
define( 'DB_NAME', 'notifyfashion' );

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
define( 'AUTH_KEY',         '8p>:g`,$]q V<-0}|k|0gl/}Mnj4D9=LSdoK(HZc:f6XmE76AidE O(42  5+)2Z' );
define( 'SECURE_AUTH_KEY',  '_ t?UTN|q>47%<^n.52i}kV}p2#r so]jTvX&rY;;`?LZZ?fr%Mx5N))HH}=0bX#' );
define( 'LOGGED_IN_KEY',    '95z&Rz1rpm$;!wEEJyH*QD}I:^J6 Jy(|OQLdM,N9t@rX NQq#8+Usx/Y1ev}_0z' );
define( 'NONCE_KEY',        '?B@G9,9cGzL7Qr>],GWFejY3y5ECSr@eus/UpU^b2C-%2mf! Y,bbwsb(x*d {4C' );
define( 'AUTH_SALT',        '0u=BO7y-/#sc%,A=xS}$}s1zp{%H+:!@bC6ho.gU<PO/sPg;JbM$VjZW0UkeX<h{' );
define( 'SECURE_AUTH_SALT', 'r&qh?*;U7UE>L+><g;eR@lzQP l9^*Ox3UBNF>TlN<(@jOzc3!HV&jpz_!O1mpVJ' );
define( 'LOGGED_IN_SALT',   '=Qlolss^API2ezQ2+/=bH+2UYJJZOE^n&D#&=+tyT7!NdBRvuMI,HmwG$`EY;c-K' );
define( 'NONCE_SALT',       'cc(V4!iPPKa$!*i,LC=0h1)1QcQ*Cz4|^Dn},j?=n}-J0SiBLIfqv0,d>3 ]FvXZ' );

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
$table_prefix = 'prefix_suffixes';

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
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', 0 );
/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
