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
define( 'DB_NAME', 'db_wp' );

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
define( 'AUTH_KEY',         '75*=?8uE6PT4-(T=v !tQIYl :)*-F,Vyia0_=O#<DA_#?r%R3F&o~Qan{)*FUOh' );
define( 'SECURE_AUTH_KEY',  'G/l/5%wU4Aqvun!JVx(RE|%ENVwyT5*/3T9cCU6/vZu.?v2n9WOhdl&ZuP%aCvtO' );
define( 'LOGGED_IN_KEY',    'O^Y|ZXX)C3}7P3ZOglnc;YuAwUzf>Y3;sH=uyse}&JQBYzMA1$gS8GpspJbtm0t@' );
define( 'NONCE_KEY',        '3!dz&N1DM[_7(*ubd#wj>B0W2Ewf_jqbGR8?pYfolnog2&&V C{YduXb1:4$L;;1' );
define( 'AUTH_SALT',        'EvV9/Btcph7,TiTnNur8Z$~@/u(G/Q-O{/x=R :k}Yv^v+.do7#q.<an|}zIL$8Z' );
define( 'SECURE_AUTH_SALT', '9RRxSeX::V}h+kP{DzxfbzpLQ%ljh5=HZ,o?P#PU!AJHm=o%}%Jp~JR-se#h4KFp' );
define( 'LOGGED_IN_SALT',   'OPt-X&? e;UCxHSk@1vp%Kh57Eee2W!5<[;cX?KS2QX(+6b>~pU}6dtxgUS)E-XN' );
define( 'NONCE_SALT',       'T^T:#0xAq:WT2~K*9Iioc8bT|W[>].C-PYXhq62##f|pTj@(Dq1v8?q9_IFt`nB:' );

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
