<?php
/**

 * The base configuration for WordPress

 *

 * The wp-config.php creation script uses this file during the

 * installation. You don't have to use the web site, you can

 * copy this file to "wp-config.php" and fill in the values.

 *

 * This file contains the following configurations:

 *

 * * MySQL settings

 * * Secret keys

 * * Database table prefix

 * * ABSPATH

 *

 * @link https://codex.wordpress.org/Editing_wp-config.php

 *

 * @package WordPress

 */



// ** MySQL settings - You can get this info from your web host ** //

/** The name of the database for WordPress */

define('DB_NAME', 'goldensu_blogdb');



/** MySQL database username */

define('DB_USER', 'goldensu_blogbd');



/** MySQL database password */

define('DB_PASSWORD', 'Golden@123#$%^&');



/** MySQL hostname */

define('DB_HOST', 'localhost');



/** Database Charset to use in creating database tables. */

define('DB_CHARSET', 'utf8mb4');



/** The Database Collate type. Don't change this if in doubt. */

define('DB_COLLATE', '');



/**#@+

 * Authentication Unique Keys and Salts.

 *

 * Change these to different unique phrases!

 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}

 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.

 *

 * @since 2.6.0

 */

define('AUTH_KEY',         '2KofYT)G?[jhhRV`_Ct?AR9d7QRS%|*5KHb8!Q8Mhoox= [.YqtX7)c8^kDs2EF.');

define('SECURE_AUTH_KEY',  '/0hZ65[#M=L%,y?LF&/]M: }kZ{z#q1xP&pT`UMa%ln}-QKSRq{~o@9NIHi9*y@)');

define('LOGGED_IN_KEY',    '`Esu3mmbzq^7P>kIp_cxe+X-4.vOq 8$}>9v8(TV~k[6{O*Q-{]xF4%&Sb_*_%{x');

define('NONCE_KEY',        '(34Y0U*j%fCL]^f#^xB[}iu$=6nv:-O]0T3MB$uET<: v<@.wMelzX*6Z5oCh~la');

define('AUTH_SALT',        ';=f/EG}{XE{HtG8_K)cGb1$d{hb:V9/(GV{Bu.`QM`;}NQ@+tu}OT63b|4GaA+Y#');

define('SECURE_AUTH_SALT', 'CM~K;/9F%&$ej{GrxUWHPQ*g7aecQ_WwO.P4Q(gT@rHSL}yQkOTd+q~!w?h`wECB');

define('LOGGED_IN_SALT',   'hCOy&T`m be$C9k6odJpBU@sbf0L_]G5j|S!4hf [>.}foQ*8@7}>Q*+R>^-7|8(');

define('NONCE_SALT',       'c=f;,T`DGbt4A/GiK~tz.*,[CZ4mJf(`RB2QulYl?W9.s]a5#m?[jsk-Ee~[ELv=');



/**#@-*/



/**

 * WordPress Database Table prefix.

 *

 * You can have multiple installations in one database if you give each

 * a unique prefix. Only numbers, letters, and underscores please!

 */

$table_prefix  = 'wp_';



/**

 * For developers: WordPress debugging mode.

 *

 * Change this to true to enable the display of notices during development.

 * It is strongly recommended that plugin and theme developers use WP_DEBUG

 * in their development environments.

 *

 * For information on other constants that can be used for debugging,

 * visit the Codex.

 *

 * @link https://codex.wordpress.org/Debugging_in_WordPress

 */

define('WP_DEBUG', false);



/* That's all, stop editing! Happy blogging. */



/** Absolute path to the WordPress directory. */

if ( !defined('ABSPATH') )

	define('ABSPATH', dirname(__FILE__) . '/');



/** Sets up WordPress vars and included files. */

require_once(ABSPATH . 'wp-settings.php');

