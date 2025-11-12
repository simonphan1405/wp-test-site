<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '4gr+{P^}D&G(OYGP/%@`4+h[3m<N.^_dIxu$ qqqVszB^z%ew#iTJW,ST=t8g#7}' );
define( 'SECURE_AUTH_KEY',   '8BJE,GHDsGE>`o.F^|4KISgm^Yb$_bQ@b8HkOS4/A7D>6u&m83SfDQK0mR.3qRJB' );
define( 'LOGGED_IN_KEY',     ']@PSfug@YsCbBC^W3Gv{Zmc&0$~NV)3HxwL;B@kFEmzVvz>5866[@Vps)RzkcP+o' );
define( 'NONCE_KEY',         ':;u0@xQFe(]%LY ]`1z$rsv>Fk@8hMA:/NZ-}7#)=phi7:m+)reEbUZRp;:(4ufT' );
define( 'AUTH_SALT',         'HDz++<$/ARF>dGrQ.d7Ks}oDNFb|Od;F6MAJ.J!%arYvQ~f)WW<18$}o_]W>e.zI' );
define( 'SECURE_AUTH_SALT',  'KX>UTbeh-h=aX@sJy]GutPs({bsrbm#%|,{fX%pyxhwn2#7W45u}$LmB)[!BJ`Cn' );
define( 'LOGGED_IN_SALT',    '7d*{.;@3j7q_EUJ=s8P7GTNX.;aW(kZ:-/58|eE>8z/>b8|}!V+bpi*1AFG2s1JH' );
define( 'NONCE_SALT',        'FGmI=39zZ{.ju/B7R>1ow&f@bxLq{MWIScL8m[G[T],g!Voc4rQ1d)16oE*iL_R=' );
define( 'WP_CACHE_KEY_SALT', '&!v 6})Jj%| 2[g-Y--.`2)h>Oh![ro}x>,-tIr}9Yl,GV pBOm3+GH3#detJh||' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
