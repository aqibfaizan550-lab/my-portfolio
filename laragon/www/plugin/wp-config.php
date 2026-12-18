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
define( 'DB_NAME', 'plugindevolopment' );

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
define( 'AUTH_KEY',         'JS{7SqjdoFo-X0aMq~_wA26iGTm9cl/Ud#58:GEkF l.bbKP=RY8PPK~]j},Qs/v' );
define( 'SECURE_AUTH_KEY',  'p!g>hwxY8t.L<mX?6IRDT9P$:|pYo/o2Xr9nL<hHw.6$M&~WX)!kW(Y4zq%R_}K9' );
define( 'LOGGED_IN_KEY',    '<l$veEYM<r^i41u^*u8(}Ws#1o#>t[)ii:]K%~`wui%ZS9yLL$nU :L6c2G1W;9r' );
define( 'NONCE_KEY',        ']A[_-5*eWU8OTuY)A)>l1%MY%,!cwHe/%twlX%qGYZrDqUF])r]{HvGe),a[;-|R' );
define( 'AUTH_SALT',        '#qmsl:!n|+dH~mQPqkBhVEZpG]zd>c!EZw47;lvh2?f `C9a(iF>iafX,}R0Rkf(' );
define( 'SECURE_AUTH_SALT', 'x,aa =}~Dv{LOJ@[>!Bx*%{NB4]Bvk_$z*?~M#-ca~5rS#%{L>uvkm}K.)PcNZ1[' );
define( 'LOGGED_IN_SALT',   'c2{nR.kj+]luARUMkq~G{K:}iOG?|d,__qifD42BBhb--#`7oEg[##Pl|,9H)Sg<' );
define( 'NONCE_SALT',       'om9p(1i:*[*pO9fUSmFM@S/,<UXaDKf6aY*h!U+=1@K;~ZbzvY:||BkUcO>hF`{R' );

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
$table_prefix = 'wp_1997';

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
