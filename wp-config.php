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
define( 'DB_NAME', 'taghoyshop_db' );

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
define( 'AUTH_KEY',         '5FM.adj+HlJrFOVSGU!0.5!LMeCb?Xi+$,|.JAMw__km[$4wi+qmB&m3{Hz-#:s^' );
define( 'SECURE_AUTH_KEY',  '3 z/CFFG2G;=B(^`hF=sZfI_ix}_BUUFfpSF,q)gP5Ur(me7j(-4]j[EW5k+Jf4C' );
define( 'LOGGED_IN_KEY',    ',?t qPgsiIg_#Rm[hFdXkx10nUUZ}CG-Qx@e>@q7lK8&ovLw]flTc}+C[fWsnlgq' );
define( 'NONCE_KEY',        'dwI!We(>^ql$/u9Ji.UD|}yO`co9*}cSRl/8@E#l7s,=dqJE|tIOp+u4h=f2G7+R' );
define( 'AUTH_SALT',        'E6)VJk3BHjGF^m^J9BMf{Q;G3@cc&+wvz-]_(zt]>6s$JSQV&|k<}v]l^@e;>LJ[' );
define( 'SECURE_AUTH_SALT', ',3J0(+jq,f@MD+)6r=rdM5}juQhok`2jhia2=>jtc@#YaH ]Oj>FhCG1n,Fn0!YM' );
define( 'LOGGED_IN_SALT',   'g.:tIqPAa0;*7R%T=MvwOK]*i{10>,e_ {S.H5zik(VcVSiE3{WOBR_$E]ca`9|s' );
define( 'NONCE_SALT',       'roP_Kn^oGu1N^8CUFA>=hzDB98~H>.L@6vSK~QSQm_Li5%,`qRK1:@hR>8!H*$/}' );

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
