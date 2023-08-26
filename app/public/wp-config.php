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


define('AUTH_KEY',         '6XWzoIfqmdqFlGz97woNvEVzQVAGmhHgX/M1yiBTAKhaWzZs6FvjquTK/hMDWc+AtkAqZDg1BkDgeoLn+gzRhQ==');
define('SECURE_AUTH_KEY',  'gb5JQS4XviR+LJdS2DFNCsjLxbN39BgIthuAnLu4FNOXkSo9X0hQOcfZvgT1HhknaFXqsYnaVEjt3iOCm61xFA==');
define('LOGGED_IN_KEY',    'vemtGrVUsAVpxIkNlBaddpYT5PSDdc1KzjryqMwvG2gC4EuP0/Ur9ipCWca6mUKb4FwhMiI4f7J99VTfW7EBvA==');
define('NONCE_KEY',        'SQaA2C1HqhXwjRfA4dW8Jfe/kaRQX2NXYknpbOW6QDh9Z765uWRJAyPgX1UMaUpOIwWScfLUWOmBL6c5PZaYvA==');
define('AUTH_SALT',        'FjsbDJ4qWZj0cSLRktvqq9A0lqmcD7HKGj3kC84wNsqAZfAxozI+bXxoZ/7rndTvV7zs9wP8YhXEYJa9QmB2ig==');
define('SECURE_AUTH_SALT', 'eUPv3zteEgX0djmsivLdDDVRM0rFnaqUX/n1nV15jYTbW17u7TyeNuD/8Qv6Lg5karMgnTlzq8v0zOiBs8DwEA==');
define('LOGGED_IN_SALT',   'QVIyyc3v/B6D5NLFnGl3IwchDzF/jSvswu886kb+DNi+gYgb5rMVun8KopzsEkQkL5rIoddMPWoMHfgd4i+DfA==');
define('NONCE_SALT',       'jrp7rNm9qGu2/SySixDO6dbuNd+I3lADWqg9Ls0cuyiZvUAKp7xdw+VBLDnKuhMq08c5wap0MAZBtKA5/smZ3Q==');
define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
