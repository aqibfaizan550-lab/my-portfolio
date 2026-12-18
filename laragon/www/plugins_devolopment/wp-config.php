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
define( 'DB_NAME', 'plugin' );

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
define( 'AUTH_KEY',         'NQcsk%LGJ$k~8+87F&2.216ZR4-{RB0c./YWI=rIwL`hDQG2Yzf^0t){yn$uW{YP' );
define( 'SECURE_AUTH_KEY',  '7B87G_*y4>u8g-+Q^2?~@%$z):E% @6o(bDDZGZj%@Tv47GPqQ(%YziAY:F!/9/G' );
define( 'LOGGED_IN_KEY',    'G!sL)9^ZH]!El{F.;cw#|)bMgAQKEz4WGE@+rC/(fru!a4bASA<4F3ttnwC Iy9}' );
define( 'NONCE_KEY',        'D][qs39p.6>n{cWL5nPI-IWj%9>va1$D^, #A! 7n=1^ _}+W=.UOXX+RQg?$n-8' );
define( 'AUTH_SALT',        '[rB+a|$|xcDoWH1QhfAs{PzNJ=Xia}4SAvZ ^zfJ]8,!^2t>lcM>,iat@y$xslQk' );
define( 'SECURE_AUTH_SALT', 'SHIbDk-M,^+gpKHO/zU$uaVc1qqzM2uVZPxb(lw+QJYMbT_A2q!z><o#/zDZ6e 4' );
define( 'LOGGED_IN_SALT',   '*2`/=PGa9s#0f3Nq9J;ucJn_iF}A.TcYjx.bP},c#*PeW9{r >xt5|#%dKdv10Xi' );
define( 'NONCE_SALT',       '2O_YdC:_(E?K!`&3]-3&.Yj/iQh<rKc24)}ia*tu#9#r-P}b|R&H=::|R)7`u,#4' );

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
$table_prefix = 'plugin_Wp_1994';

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
