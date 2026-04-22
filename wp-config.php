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
define( 'DB_NAME', 'Mavia' );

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
define( 'AUTH_KEY',         'X`#z0HnJK)nt3k&O1RrT,E]*P(AspfpKv7Aq@]/5u@8B.:HSB~XiaW;j1e/d7_`Z' );
define( 'SECURE_AUTH_KEY',  'aC?Z&3>uigP9!nrX=3+C/$`$Oe(?]%)$z~0=CWB *d`c9zQ:6T^GXWs+1FsD~OO~' );
define( 'LOGGED_IN_KEY',    ',?iX[w`8]u+4}/kGNp@J&X*>fBj}Ez_O7dK3hhbSOB$(>}x8gyD#tCQR.Z~K3fs=' );
define( 'NONCE_KEY',        '>K.r+iQ z0c@YK%[U30T dN$CkAXN7W<`:g2BDMpuZW,eAI.uZ6vUt0~d(6L-q07' );
define( 'AUTH_SALT',        '#b&D5.gvgPE=zm6f}.tq|G1fPq&1SB#IPeBi{dNe8m~u4hZ~jq9<Lu;tcQ}zeJ2Z' );
define( 'SECURE_AUTH_SALT', '{C6R+AGIdgU;zCG9C.J*0XtP97>`0ueZ]^*:}g(CaAk`S)<;3cV<&!rm7+.!J+k6' );
define( 'LOGGED_IN_SALT',   'j/8]|[FtZz8*<OPa=)Y>4GoJjP{6n#GImH{=qJ]:.F5pX?-~1U/Jw#Ogz[J/Sb (' );
define( 'NONCE_SALT',       ',Ru,K6C6*K2k7cF^OEjG;*MSoJfQF`0PeTmviYN}zQbeyU0i2`8S4;)dej?>+9>+' );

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
