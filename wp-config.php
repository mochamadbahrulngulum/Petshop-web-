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
define( 'DB_NAME', 'petshop' );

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
define( 'AUTH_KEY',         '|n)#Q!Ry124;libzX7Bl71TFw2tY-]odkflg5A1jc4Drnu^IYb;SivS8k-Xh {SQ' );
define( 'SECURE_AUTH_KEY',  '.g%>z`X,^,(p9W$VN`2s=+`B(v39k8m(RmIE^,hV^fDu|$4p=z::$`{3!/^5C Km' );
define( 'LOGGED_IN_KEY',    'rdW?LUN,1u_0qV+kUNt(?l-OT;4qgp,s?x^lK$E:o+gh;F8.-J>~Qc7A-frG(0=c' );
define( 'NONCE_KEY',        'S=l.}/QSh6T[1_nJU8]254I+bdvaoNdku/M0QI{9DXxr0g8j`LB5Rps1l2+/P=H/' );
define( 'AUTH_SALT',        's=6PU78?/Skc`gOnT2MX4@?&MB9.eiNLe8V>_ABur-FxU4E4@M+96;q*nu7a%v~y' );
define( 'SECURE_AUTH_SALT', 'ROX$b1/i*VrhiUa>}PeU2n4S0r*}nWG&5?h&o6nVgw$D0DPs7af:]@s#lUbR0zi>' );
define( 'LOGGED_IN_SALT',   '2}ya%/=_}CM2?dC}8(v#Xh_Zq]!r`3q^R.qYoe:<+h=L@TFUb?lMi:*S8#(%g=.W' );
define( 'NONCE_SALT',       'ZaI,TWJYY|TvHzhzMKRK{:m5Qorr)q]g=1$u8qWFj;#c[Ldtc^p,Eg4_~Ej0gbh9' );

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
