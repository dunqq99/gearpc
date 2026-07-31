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
define( 'DB_NAME', 'dellstore' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',         'l9_hU?W>s,sV|C#;c_2&u2h1W{k.xO}oM7c}N$H-a[rP(S7fX4aL}Q6n@7bK.v3/' );
define( 'SECURE_AUTH_KEY',  'T;J`oB8s,sV|C#;c_2&u2h1W{k.xO}oM7c}N$H-a[rP(S7fX4aL}Q6n@7bK.v3/y' );
define( 'LOGGED_IN_KEY',    't.R+3-v=kU:0T84x0[vHh7U+fQ6n@7bK.v3/yO-u:K5+h7t4wF_`hN=v}C9pT4gR' );
define( 'NONCE_KEY',        'w;Y-v9oN_fP.P3g/k.h/uG9p+G6vH.p=7bK;v3/yO-u:K5+h7t4wF_`hN=v}C9pT' );
define( 'AUTH_SALT',        'e`K.w3-v=kU:0T84x0[vHh7U+fQ6n@7bK.v3/yO-u:K5+h7t4wF_`hN=v}C9pT4gR' );
define( 'SECURE_AUTH_SALT', 'q;R-v9oN_fP.P3g/k.h/uG9p+G6vH.p=7bK;v3/yO-u:K5+h7t4wF_`hN=v}C9pT' );
define( 'LOGGED_IN_SALT',   'c[H.n_w3-v=kU:0T84x0[vHh7U+fQ6n@7bK.v3/yO-u:K5+h7t4wF_`hN=v}C9pT' );
define( 'NONCE_SALT',       'k;S-v7yK.fP.P3g/k.h/uG9p+G6vH.p=7bK;v3/yO-u:K5+h7t4wF_`hN=v}C9pT' );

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
define( 'WP_DEBUG', true );

/* Add any custom values between this line and the "stop editing" line. */
define( 'FS_METHOD', 'direct' );


/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
