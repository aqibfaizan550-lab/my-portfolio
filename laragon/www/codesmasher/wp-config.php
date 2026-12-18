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
define( 'DB_NAME', 'codesmasher' );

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
define( 'AUTH_KEY',         '*p=apQujgC>`5kiB3)5)*x=0a|Zm85vVO&`$/-Ao+(@MHb`a}!#2#PAQ-1yx)eH}' );
define( 'SECURE_AUTH_KEY',  '{Zk&ridZ5XI-QZ&,hQ4L64hzCi%;8o%$wZ_roMkW1|zYjDKb(j$*q(t9m<TO,=5o' );
define( 'LOGGED_IN_KEY',    '{-%hJzayH<JM@o9=i&2TU-;p|`S~Tt]TVboVm5eM,4I-_EOA=g!>/!|}F,]UIa=[' );
define( 'NONCE_KEY',        'u-?qk(!CldUv!*Mqp%]$AiwjJ|B<,`V95UX9G~>]=b3 F):|88O5laXZ[B,POHG~' );
define( 'AUTH_SALT',        '*eHYtp]=7[~]|U9*`|EiV[=@z:z8R]z0={DT~>4WJPbS:&PRsT<e5$|k0|[>Wf3w' );
define( 'SECURE_AUTH_SALT', '=kcKfHm>fL)IaR#ys}55s(=*}4/=Q?B%2DGn(+xL8mQSQ;4[y<&@0#=>Eng6I=Pp' );
define( 'LOGGED_IN_SALT',   'yBr[?_WCyu:cUYNpJD$F`Vk0 z!fsJ=~3Bz3.2jZb%ryHU&N^mU?RR^v0L|U@nDL' );
define( 'NONCE_SALT',       'X_9}Wd,y )vwNRS9-IN?:hEd+aj}n#u6Ru3BF0%e-,g`f9u%ax(Mq.8HK/hr6|g~' );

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
$table_prefix = 'worldcup';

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
