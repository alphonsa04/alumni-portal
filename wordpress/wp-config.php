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
define( 'DB_NAME', 'alumni_portal' );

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
define( 'AUTH_KEY',         'N;5-DrRj}ati6KsmZsMr*5wwF57<(B*=XM{se}tW<A3eexLXN)1xRa&%|b f({ x' );
define( 'SECURE_AUTH_KEY',  'K@v<7hM=NQ][pNCdSp;?4r9^A16N%=q_)m)rcFLRGDqM%lQ^ VPKwi m27shRP8o' );
define( 'LOGGED_IN_KEY',    'f8p?1Qr`(S{H96ct^[D/q9pz<8-7tF5H$B=r$(wc@ioLuYzF,CxvmG>vQ7Bxwi9Q' );
define( 'NONCE_KEY',        '!q5?X`JRh0<$O^.x*mXW2%M6%8T72H]4!9.J^;#=j6tC:=5Z3Qg4;-7AmJ!r=OvX' );
define( 'AUTH_SALT',        'fF=_{brJX{pRd|vmkx+me/aBh~KZ@4b27P]duDZcsh>D@f#oJshh2>3,J^LoU~[)' );
define( 'SECURE_AUTH_SALT', 'h#~>bvVezopNs-T%Fz9/y{j3M$vT0`m_O4&[n,96nrA?I5?xv:2Vk.NZB8AQD3Xm' );
define( 'LOGGED_IN_SALT',   '$6AN%|@c/2bEbP(=AS<V$d:j]5=[)Jk5nAX^5mvDV.heqqg(%f&:l>6I`O~/BB[v' );
define( 'NONCE_SALT',       '?|vgG7{K[+Xwsd?3-t5>PUg<[a54==U5cc*E Zq{#81F)E3$wbU9d$SZ$7vXr+YD' );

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
