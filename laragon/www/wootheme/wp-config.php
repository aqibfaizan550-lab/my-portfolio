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
define( 'DB_NAME', 'wootheme' );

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
define( 'AUTH_KEY',         ')t.UkX75?9p4?%U~$i8+-][}BkJBK*c(:8ZdX4-1:?LHkV9z|UQcQkBU2*gRWdaX' );
define( 'SECURE_AUTH_KEY',  'j >+c!sE6aH8D=Yr}7P4nEO(7v8y5H1&ugQQJtXX+#1b/)}-f 8RlNbGU;/,%lQz' );
define( 'LOGGED_IN_KEY',    'LXkMwKklwmD?^)UbyM0=c6Q??^u@+ARK+PGhe2C2a;9+?]W}2~wX%QRGfzpb<D)N' );
define( 'NONCE_KEY',        '5<#JZcZ|vkTXt44]Sr.o!#EYk[CeANMq^[OCl}4U&5fM]OCJ6jIfm.Wpr0;<FF#D' );
define( 'AUTH_SALT',        'lgcj?V3fD$fzMwj>kM#C]gL~_!@AY3!}NyW=9DlH4#wzRJ]KKl0zpy3 ?W=F=DsN' );
define( 'SECURE_AUTH_SALT', '#!)<?eW<5T*H8>0C8[1dUpww|:1h+}d}K[Y*Tv>9af2>ifR?eWW2w,(&Ydo?@IWB' );
define( 'LOGGED_IN_SALT',   'M=,7_/ wz40Gy^2I/-.JNG|#FTfKD(!T1oh9|j=N8LT$gk8/Lj|hgHv;w Ut|Pw3' );
define( 'NONCE_SALT',       'Xq;r9rYu9+Dz;|PF0=9uS9GCs23]Gmu/;Mp|>XlabMjfBU=ghsEd`?_W;viB:3Hb' );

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
$table_prefix = 'wooaqib';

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
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
@ini_set( 'display_errors', 0 );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';