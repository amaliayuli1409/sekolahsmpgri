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
define( 'DB_NAME', 'sekolah' );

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
define( 'AUTH_KEY',         ' N(GKm`g2O1]b6E7V6gJ>ckdHJ&PJW9ylgsm;^ni3r%VT&r##iA*s*jwo5i,-[}R' );
define( 'SECURE_AUTH_KEY',  '`zuoWD^<h3hcfI]~Un)9C)`ucTUYd^81=JAl5f)p_`r4 ?6p|g;*x_@+?ll:^&(+' );
define( 'LOGGED_IN_KEY',    '~[jEz(<+GZ@09KQg)!ufv=e>gTN0LT~g8ys5SiBi,mY1G* 2o&!~+*(Nev3&z<h{' );
define( 'NONCE_KEY',        'TH=vhgmx@rNN5os6!zXY}gozE0|Tl#%E]D}BhUZ9;bt5@bsAT>nasBclhv2-l<DG' );
define( 'AUTH_SALT',        '6wmFf4FOG!g/)S$2[<S{[fv64p{ RE4Zxfb/m#4?FMl>(j#J`~ToddREKa2ox7ir' );
define( 'SECURE_AUTH_SALT', 'gL_WJ5g0P2sMdfF uR5muh`FpzUy(9ciX#T[QiF|WjL6s^3hgIL, *E[uTbN?9Ej' );
define( 'LOGGED_IN_SALT',   'G6;#q!S}~[n}PO{kfs/@Ykc%]g;fifF0Ge%wFX^xY]#tjCyXNiP%!gfzF/%x*[ED' );
define( 'NONCE_SALT',       'zZd{> !kL1UqvJJ.bLH r!+7st`4F<1xD+3^q_lxiUWf]%t<@WCBDcb-Sa((6)R;' );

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
