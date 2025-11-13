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
define( 'DB_NAME', 'u521485282_cn19T' );

/** Database username */
define( 'DB_USER', 'u521485282_g54W4' );

/** Database password */
define( 'DB_PASSWORD', 'ZtLlSIGxxm' );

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
define( 'AUTH_KEY',          'q%DD>9u{QcWI}lX5 Ana.htl?]dtZ0j,nLTR0M&(djh[wN+Z]>/C^ 46}^h2eV87' );
define( 'SECURE_AUTH_KEY',   'Z^j/U_BZ}.~cO{TN5f#fu1h}DF|`.WD04)kjf2XI.p#49*^7zTIwjPkdd|5n4kD<' );
define( 'LOGGED_IN_KEY',     'Nm4,jO~Ax[uS8gPc8KLpUPYdDT+P=I=$Z{:xl9-f=D u{aMU{fN:*^0a@0%YQ}p>' );
define( 'NONCE_KEY',         '3|E@Ch>3lhYTf5b]$NtB(*Z69x(#^4G=1Eef,+t}>k|QX%_(t*6UNt]xw,qVtwdl' );
define( 'AUTH_SALT',         'OYU-81*!$>xDAQSH_.2ZFFlHU?C^.B7W/]}AWV1|:/Y2=!;bS68h]U:Zbt98+_G%' );
define( 'SECURE_AUTH_SALT',  '{^6U%_$v0bpOCUx2T]BnU;WZm=c-00:V<}5[L5izL-Ho+V(,z9H$+dorLtl *$W7' );
define( 'LOGGED_IN_SALT',    'uJxyV)bwjC-!%>bB-rZMkq1g6oSNCNn&BL=6AX!LL>5k_;|B5|8N.ET,Gq6CqwTF' );
define( 'NONCE_SALT',        '}9J#G}]+(:Rt*buL+QJ738oO~t.MOf}E},3O 0iJzsSrA@SCOe8bi*:3y15#Tqfl' );
define( 'WP_CACHE_KEY_SALT', 'gZK)/Fk@:1}s:crUUhDO 9V3)e@$~5-;g?aIW7h`$R{f(Pf]?(W,,1IMgaNod8N[' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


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
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
