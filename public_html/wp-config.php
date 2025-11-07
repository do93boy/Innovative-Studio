<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u963923118_sqKDd' );

/** Database username */
define( 'DB_USER', 'u963923118_Ijgzg' );

/** Database password */
define( 'DB_PASSWORD', 'Qb2dTbjNKm' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'dO_L@ueeu3)NLZJ*h@F;8FpaC>#/>X@h&x<vK4Cg5P5w9ria%`N&8wr#Sl|}$qPE' );
define( 'SECURE_AUTH_KEY',   '%A9OWt[t;o5#Iof@hs,k>j~J;OcS<-LFeZ^[?^|V(vf+oE=`0^K :ifq^.dB9Vbf' );
define( 'LOGGED_IN_KEY',     'CPNW]_]`1 ,v`#?>R>ni`0+GD~Bf]ijdq;f!Qqy@3MH-Obe9Q|T3fS*)n4S[/keZ' );
define( 'NONCE_KEY',         'NR[yKCPnK&QDm<z+V~mvLVn{Y$%Dn3{T_s?dWw1&]RRE_M+T3~YZkn+y-)uJ)YlM' );
define( 'AUTH_SALT',         'j3 trG[Wr%=U.d<bf8nie6BgxR4kk&_UoK)Xu;;bN5&-hJl v)P|{XYWd1n&YqMu' );
define( 'SECURE_AUTH_SALT',  'x./Zn?0_KG~ejw0|k5e@(@X MB[e}y)LmgT[30FZ?n]^QI<I8U=iw1BlPhR5yfSn' );
define( 'LOGGED_IN_SALT',    'm3cA1VChMHf4g|Cdjm`lI<.E$x`neNtl1:wCyGrJZ#F3)J6s+Muy;fa5]zzGwXuQ' );
define( 'NONCE_SALT',        '6z8V6U#f#eAnb/s{=CLGLi[z8Nz)BeN>cE*Vvcq-aYaR>t|,7#8pBHOq;#<IQoJy' );
define( 'WP_CACHE_KEY_SALT', 'f^Xx6ZGAJ9giO>{b#-usnt4$ kG4{;/2iKv*)R]r*9g|[WI!cA$*YM|.Mowz2 3l' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '1eb8eb2284cd2c6c09c0432d859a7a91' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
