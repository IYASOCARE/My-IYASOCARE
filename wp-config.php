<?php
define( 'WP_CACHE', true ); // By Speed Optimizer by SiteGround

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
define( 'DB_NAME', 'dbkxy57fubuj8b' );

/** Database username */
define( 'DB_USER', 'uvpsavyc16pv7' );

/** Database password */
define( 'DB_PASSWORD', 'qaqobb5ixw86' );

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
define( 'AUTH_KEY',          '07dX4$H uoRk,3;P;T[NHo!3ky9!|B^9)<cWV)Ne`CTgIF3nRQJ.%!-H{$ontQIS' );
define( 'SECURE_AUTH_KEY',   'O7l$do9uPY[$*Y1uFNxIE.![p}E,Z}N&(SG-C~b:C|HA->Vkedgfy=lp$ZM`8mDk' );
define( 'LOGGED_IN_KEY',     'oWbTQA=*y38^Gd90=4$!gz27>-dhnqlZAd^Tpj}j[QsMg41-/M;/h=|c/Mz]r/]j' );
define( 'NONCE_KEY',         '^x5.Cj[Rao>q/%-`>/U>X0bxZ([c>-sek%[CC!e/ o5.CbI~{U1JF%o,5d](PK19' );
define( 'AUTH_SALT',         'cKAUC9r)3Nxvf1>T}#{=!(y3{#8g+hxb}WgV/WXEQyGH9J.?2*-?2)-lFUm|C,}e' );
define( 'SECURE_AUTH_SALT',  'B+A(<.BvSDQaV4t!>3ccFd`%Z1>jsl8uuz^aO}8-653;{&5^SFr!OnVEL*rH0xU3' );
define( 'LOGGED_IN_SALT',    'V>Y}c+!ta(+ql~)n3fbZ,>7=Z5O0G_|my`Sho?@Il%p-In+QQ@:CsZT/K9*YN- 2' );
define( 'NONCE_SALT',        '_i[[Sy$c!otBjJXHdn6KV?8yG*)tt-Fz8@#:<.goabrh8#:qt?1E}0=VoOT^e]XH' );
define( 'WP_CACHE_KEY_SALT', ' zZlDT~rGq5zQ/(Uhq?m7K7#Pz?NyT=x=ujksXt-8ui@zL~:bMo_#p|G%&O2zR:K' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wnd_';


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
@include_once('/var/lib/sec/wp-settings-pre.php'); // Added by SiteGround WordPress management system
require_once ABSPATH . 'wp-settings.php';
@include_once('/var/lib/sec/wp-settings.php'); // Added by SiteGround WordPress management system
