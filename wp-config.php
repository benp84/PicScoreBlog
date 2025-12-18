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
define( 'DB_NAME', 'picscore_blog_251217' );

/** Database username */
define( 'DB_USER', 'picscore_wordpress_202512' );

/** Database password */
define( 'DB_PASSWORD', 'c6n3ThaqWBFu' );

/** Database hostname */
define( 'DB_HOST', 'photofeeler-blog.c77lkggudyvq.us-east-1.rds.amazonaws.com' );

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
define( 'AUTH_KEY',         '^*Og-V~(Lj9xPx1kFGZuRqn(Av)SLV)5+mct1h#)q+V(5n]d_HJdV%K5)DW5$(E*' );
define( 'SECURE_AUTH_KEY',  'M}o(iSG*^1LtZYSYQ8$r+R&RFN6^d_1C~u5!klleM1a1$|X$dBylV3Z[8o^O5rDX' );
define( 'LOGGED_IN_KEY',    'd#`PbJmk5cFMi4O{8 ?*q;oC$&P|NJ0JIS]K2dOaW2f@U}E>e=DI.)B3tg(RDTC?' );
define( 'NONCE_KEY',        '!yx#+ugXX{e>jO`L4nJL0dtsYGCzYyvo^w$,3w#ipUpl7uFA9LlaVi7gm[2/1q33' );
define( 'AUTH_SALT',        'i`eBJftcM*9 eZRfCrw.Z%S;c;qK{LoXHL,-F%OeBQth#j-TkRgenaJ/c[_2A/6~' );
define( 'SECURE_AUTH_SALT', 'vR@-9J&{waCP#-~(?qy&s!fz*={A<D;Ew4jncY!H,hUWUz;qO=~AgtVnU-_D;qR_' );
define( 'LOGGED_IN_SALT',   '9-e]&/&>esG^m^ju~;?1DG~1:(>dKcEp*f1)s9M_h2a:f]0w?U7R@$&hD|6?)Q63' );
define( 'NONCE_SALT',       'YutSDFSW4@X|,xJL2&m8[;yotSFZxmq5Fq%M(}vWTj&:6nm[yuRKI^%wn|F<+W![' );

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



define( 'FS_METHOD', 'direct' );
/**
 * The WP_SITEURL and WP_HOME options are configured to access from any hostname or IP address.
 * If you want to access only from an specific domain, you can modify them. For example:
 *  define('WP_HOME','http://example.com');
 *  define('WP_SITEURL','http://example.com');
 *
 */
if ( defined( 'WP_CLI' ) ) {
	$_SERVER['HTTP_HOST'] = '127.0.0.1';
}

define( 'WP_HOME', 'https://' . $_SERVER['HTTP_HOST'] . '/' );
define( 'WP_SITEURL', 'https://' . $_SERVER['HTTP_HOST'] . '/' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

/**
 * Disable pingback.ping xmlrpc method to prevent WordPress from participating in DDoS attacks
 * More info at: https://docs.bitnami.com/general/apps/wordpress/troubleshooting/xmlrpc-and-pingback/
 */
if ( !defined( 'WP_CLI' ) ) {
	// remove x-pingback HTTP header
	add_filter("wp_headers", function($headers) {
		unset($headers["X-Pingback"]);
		return $headers;
	});
	// disable pingbacks
	add_filter( "xmlrpc_methods", function( $methods ) {
		unset( $methods["pingback.ping"] );
		return $methods;
	});
}
