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
define( 'AUTH_KEY',          'Yy5~*odVf~n[|c+wG{4lwP=`K3d$<nvn2wmm=t%GGI([BzApX[.isZXh&bW)%a*^' );
define( 'SECURE_AUTH_KEY',   '{*;|C5.Z=OL^( ,oau}+M{K^f Q{2,kdooU=W{X6UUWV6ksCmOfs9ljPT`ROC5cE' );
define( 'LOGGED_IN_KEY',     '%LD8pvU|nhnX0rQCbg{%xHRsir4-AF+WVbYJ#h{<CltW(mK@&H;1<J]e-&OYvEu(' );
define( 'NONCE_KEY',         '$K;Kdcw8o~kG+r1@t).fn9Q4qY5=^H1lCBm{;l{gBDR#3_acl-`Vx~v7$FSo/qg;' );
define( 'AUTH_SALT',         '2Gu~,%%4;0FZk5@;sY,589]s^-n*_-:;9:u/~i?1jb &5u_Ta)VD5J+-,wyg=9>U' );
define( 'SECURE_AUTH_SALT',  '#K_LGnVkKcss e=> 84B-L4L]SPB)p>,%V3~AT}WPd!8C6ybi~#|!OG:W3k++WGS' );
define( 'LOGGED_IN_SALT',    'KTn-52T%WCNW6etM[Ir{^n[)M@Oi&~ BB~OK$VvU6OwON}0XPSrqa=ezqm#Wm8m(' );
define( 'NONCE_SALT',        '](HL.M1erb.]SL7n&|[OSOS)hC7cVd(tE-mb9ruO4*n7ImX#)t@VdjHQ6VLn t>@' );
define( 'WP_CACHE_KEY_SALT', '*:fv2wgT?-U$ A7b~Tbpy[ugFc*l`^~<YzM2ve #9o#wxeTRJc*R;=JO:o?N9X-o' );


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
