<?php
/**
 * config.php
 *
 * This is the main configuration file.
 * It contains all the settings and parameters needed to connect our database and to set up our application.
 * We are saving all settings into constants to be unchangeable and make them available throughout our application.
 *
 * @package    restaurant-reservation-system
 * @author     Ana-Maria Lublovary <anamaria.lublovary@gmail.com>
 * @copyright  2026 datikothechef.com
 * @license    https://opensource.org/license/GPL-3.0 GNU General Public License v3.0
 * @version    1.0
 * @link       https://github.com/amlublovary/restaurant-reservation-system
 */

define('VERSION', '1.0');					        // Current version of our application
define('COPYRIGHT', '&copy; 2026 <a href="https://github.com/amlublovary/restaurant-reservation-system" target="_blank">github.com/amlublovary/restaurant-reservation-system</a>');	// Copyright footer of our application

define('SHOW_ERROR', true);					        // If set to true then display errors on the screen (recommended only during development)
define('LOG_ERROR', false);					        // If set to true then log errors to a file

define('DB_SERVER', 'db');					        // Name of our database server (usually localhost)
define('DB_USERNAME', 'datikothechef');		        // Username for our database
define('DB_PASSWORD', '***************');	        // Password for our database
define('DB_NAME', 'datikothechef');			        // Name of our database

date_default_timezone_set('Asia/Tbilisi');          // Set our time zone which might be different from the server's time zone

define('MAIL_ERROR', false);                         // Show errors when sending an email?
define('MAIL_SERVER', 'mail.datikothechef.com');   // Address of our mail server
define('MAIL_SENDER', 'noreply@datikothechef.com'); // Our sender's email address
define('MAIL_RECEIVER', 'noreply@datikothechef.com'); // The restaurant management's email address
define('MAIL_USERNAME', 'noreply@datikothechef.com');  // Username of our email account
define('MAIL_PASSWORD', 'Datiko123!!!');               // Password of our email account
define('MAIL_TLS', true);                           // Enable TLS-type encryption?
define('MAIL_PORT', '587');                         // TCP port for outgoing mails

?>
