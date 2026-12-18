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
define( 'DB_NAME', 'ecommerce' );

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
define( 'AUTH_KEY',         'P[FI5t eQ9f )LCk];$(EIMsa&ExHsKj<v&5@jgC@Wol>.<X5e%9ZY)hFyc+Iv1e' );
define( 'SECURE_AUTH_KEY',  ',2ZqWOo(f=dPtp[x11Id^%+78BX]#v[2BT.:&;5]N4+^QnEc$_mn<d&};nmLzNAm' );
define( 'LOGGED_IN_KEY',    'WTN~YcU{Q$hti+ym6--v`Qa+FPwh;!-}+S|C]8A})XDgM_0)$VxoI[3SSlQ~o{J1' );
define( 'NONCE_KEY',        ':FFPCOKS(Zc9T?{E! )xnPEM~cn0q0;lJyFVn$2Mz>6LD(k=hJQ5C61n4~(1PXT;' );
define( 'AUTH_SALT',        'zL%q[Ix)]<0?%O;Tpz)I|?@f?Ny&n&svAI6tl`?ulluR-.j,]@ZV6N83cydAH@6t' );
define( 'SECURE_AUTH_SALT', '-Rl up[+?#*_ugTNQ*B< ZI;JZuw(9[F]FZg_|rtq@s`j`]b&krS1bpsM`J^EKRm' );
define( 'LOGGED_IN_SALT',   'cVCZYhqQGqC?UUrE;h|g7aY5_IvNvpx0#N/KcOPQc*)TN8Ik3Bb] vPwgD)%tHUL' );
define( 'NONCE_SALT',       'pv_Qx>&vi]bBl,<C9RvCp)3VWOt9or(A%5ml,pLhgoDC3S%/,7Y[9|e&hu=>Y)qB' );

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
$table_prefix = 'uthf';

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
