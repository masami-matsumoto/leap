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
define( 'DB_NAME', 'mifad_w4' );

/** Database username */
define( 'DB_USER', 'mifad_w4' );

/** Database password */
define( 'DB_PASSWORD', '57zpfpykxhra' );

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
define( 'AUTH_KEY',         'B&=S_O z.SWLL6~O#zDLnhZ+I>/:o`=IV=E,3x|P&jyIq.q/vYgTF$]*<sMtQn3u' );
define( 'SECURE_AUTH_KEY',  'qA1EP7-c:TlZZv$K~mC2tmx4bD.8uXE3wv=N6q<z-{tMd7aOS5O7TaD,@~Jhqszs' );
define( 'LOGGED_IN_KEY',    'l0`x~+KiTmNdF,p+5tmNKWnof-uS,qJ(XP NRRLdn>^Y`b2Y0HIJiP xK^N8K>,i' );
define( 'NONCE_KEY',        'X_~hw i2:UcrK5JNbx(Q(lEp<,K7J5&aEn^&~7i?f1*f]>!L*>Sh`74Y5Y=w>P~J' );
define( 'AUTH_SALT',        'Z^daThv!f>}.168EmT*tj:q2s/Q%4bTKqS]6$HjdhYIQ%3Mw(RA>8RFlIn%QAd]J' );
define( 'SECURE_AUTH_SALT', '[r$SNKczJ?b+By-C*O]A/e|SI$q;X8.]H@bp4gI9v%qPT^7:@;E;nF6u, c>}v^P' );
define( 'LOGGED_IN_SALT',   'iwhy4{dnEX@^FWix[9L`]5<].2[|l.WhnI0a]I)V;n_x^_?}&);1N:+mcER;P<Tr' );
define( 'NONCE_SALT',       '%q[MJ +5?qr=t>C3DI[KIg?AKTb7Iip%>Kiu`kE((pU-Lar!;|WSz;#%upKV~@t4' );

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


/** ContactForm7で自動挿入されるPタグを削除 */
define( 'WPCF7_AUTOP', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
