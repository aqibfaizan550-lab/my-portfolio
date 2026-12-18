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
define( 'DB_NAME', 'ticket-support' );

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
define( 'AUTH_KEY',         ')N$Z&jM&B&S|,DQLo)ikWF`Fl#q}k</!!OnP|>Ot/H(A^kiM]oKaL_RXk=*z~ANs' );
define( 'SECURE_AUTH_KEY',  '*6utx[gSj.L~Mtv~<UH<GM!l,G.#;mHya-W f,&1oZUy43jzAywaed4r NEhD%Y,' );
define( 'LOGGED_IN_KEY',    'nE61[%K%iHlw?OGQ!91@c)mdLM]L*]X`uL-%X@ovmT@+kh4xRV7MVZSaX~hUyxF]' );
define( 'NONCE_KEY',        'vp9hz+e J[!JN%(j94174*s]aF=OTQ-?F#Q#T--JF3GigEG&4LwkRCVjLap>n[op' );
define( 'AUTH_SALT',        '<d^ru)<IpkFA*sk#+PwG14%5oBm7X7=NPxr@f6_RI3hyd(G{:E4]N+E9#.V,q,{)' );
define( 'SECURE_AUTH_SALT', '-!9!]Pp(I$0q:YV4Xdrzn@LV3|d}A:[W&RW8PpgO<v&tqG[0pe23&lrq~/%.K5y{' );
define( 'LOGGED_IN_SALT',   '?S8SZ|7*MQxq+8|5b^cOilpi37W~3D]a&QC@:@3N~W1O=j&FAf28$$x/2B)n[bfS' );
define( 'NONCE_SALT',       ';3m%k1=] ih ,;?._/Xo6kyR-y;tGmr-dX!*>Z!i  mec~&W6>-J,`!g+:%S?{,T' );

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
$table_prefix = 'prefixes_suffixes';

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
