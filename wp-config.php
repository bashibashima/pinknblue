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
define( 'DB_NAME', 'babyshop_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'vachivachi92' );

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
define( 'AUTH_KEY',         ';04H$W<ePdRWZK~C.E:6d~$iZ}2FMU|[/{N;Pg:(Wi>U8EXUT-&C9]mWN6>^|;E-' );
define( 'SECURE_AUTH_KEY',  'Tp~6T-aMP_GnME#/ ?5m1[b*G,mTr$X1QaPVIY5tLD7lZU`X|wfnn493YV!oH/Xr' );
define( 'LOGGED_IN_KEY',    'BTFJn4//c+1Q5!Z_@).cEUjj?^S~D$BIn.+8XgNdBaM;&#i*Y]#8^~R]lSH]zeT[' );
define( 'NONCE_KEY',        ';[x2=<nvzp+~*D>UV-Y)++zLJeZ:!FPHvbZW_WLB#R*5GH~6:juC?WWr549n`BcC' );
define( 'AUTH_SALT',        'm2VH6#m>S_VxIr$T%&ljD* x#%+^CDK$k!{mq?7hnWw4OnuODDc.m=9MpYaV)6P6' );
define( 'SECURE_AUTH_SALT', 'VyVf,<r~PO@uFHqdhN=Q4KCAi%wa(>z:m&bv[gz[rHA9F^E|=i%j4.@D6}wQ@OQ@' );
define( 'LOGGED_IN_SALT',   'E>Zf3O=a3:dOGxLZX[e45Z+:]knK@Ol~;EvDp6WWQ7f,d*c1z%FzTht[/dLO&:ld' );
define( 'NONCE_SALT',       '>KAIIgbU5 %jUfV,qU|?9kW<t(J:E+n R7X-on^&1q RMd}ek?9..LuvVKc<0:n:' );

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
