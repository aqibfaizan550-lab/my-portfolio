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
define( 'DB_NAME', 'notifylaptopswpdb' );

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
define( 'AUTH_KEY',         'jJdW#I?*H,ab&MrF*=K3xl1T.3|[|d9}LYBAi9[gLx2o<U&JWEj1fae(!)@#xWvn' );
define( 'SECURE_AUTH_KEY',  '$:QR5~>D}D&BweKcVU+NYm)z^5HhX_Mx[q*bijwcv$do^;QD:(v5:1hhg;uXRs5V' );
define( 'LOGGED_IN_KEY',    'b;s+uQ kI:f/)j=U_|L5-0>8+uIPJ]!Y]T| cA*3p##OJgsJTI,YKT+[mX5&UAEP' );
define( 'NONCE_KEY',        'F?D3?%4oV*BK8#6Xv$+mfcn=kzz~8zxoz*Iy9%v([</#E6;LQD4c<J@Y<2kA{MIg' );
define( 'AUTH_SALT',        '-d-fIdju^s1fCOBXSFBJa2e~faHx+tg7yg%*GJm2Zg/E#wzB2Ul`w)9::3>bBjsR' );
define( 'SECURE_AUTH_SALT', '8A=#2*ago[c>($-tL}#3q,z6aD~w$U4.a+Z-s0fuqj?yW@QKBKOvsKoR>Wjo_&C8' );
define( 'LOGGED_IN_SALT',   '$O`_xaeM(o*sC|a2Jr8pIJhx0AdN):n=H[K>iW0waNLLWBl5QI7T/nY4zTq~@/b.' );
define( 'NONCE_SALT',       '^B/%o4DOQi -7)7@h).[QU2g%A0:PK626V [/p<^r`(Uf?d]_wS499?<6?}G@JW[' );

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
$table_prefix = 'notilaps143_';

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
