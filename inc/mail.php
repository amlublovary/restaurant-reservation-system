<?php
/**
 * mail.php
 *
 * This load the necessary files for sending emails using the 3rd party library PHPMailer (https://github.com/Synchro/PHPMailer).
 *
 * @package    restaurant-reservation-system
 * @author     Ana-Maria Lublovary <anamaria.lublovary@gmail.com>
 * @copyright  2026 datikothechef.com
 * @license    https://opensource.org/license/GPL-3.0 GNU General Public License v3.0
 * @version    1.0
 * @link       https://github.com/amlublovary/restaurant-reservation-system
 */

// Load these necessary files below, if they cannot be found we will throw an error and stop the execution of our application.
require_once('PHPMailer/src/PHPMailer.php');
require_once('PHPMailer/src/Exception.php');
require_once('PHPMailer/src/SMTP.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Create an instance of PHPMailer class and save into the $mail variable so we can easily send emails (passing "true" as the parameter enables error exceptions for testing only - this is set in config.php file).
$mail = new PHPMailer(MAIL_ERROR);
global $mail;

// Initialize mail server settings (as defined in config.php file)
if( MAIL_ERROR ) $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Enable verbose debug output
$mail->isSMTP();                                        // Send using SMTP
$mail->setFrom( MAIL_SENDER );                          // Set our sender's email address
$mail->addReplyTo( MAIL_SENDER, 'datikothechef.com' );  // Set which email address customers should reply to
$mail->Username = MAIL_USERNAME;                        // Our email username
$mail->Password = MAIL_PASSWORD;                        // Our email password
$mail->Host     = MAIL_SERVER;                          // Set our SMTP mail server
$mail->SMTPAuth = true;                                 // Enable SMTP authentication
if( MAIL_TLS ) {
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable implicit TLS encryption
    $mail->Port = MAIL_PORT;                            // TCP port of our mail server
} else {
    $mail->Port = 25;                                   // Use default TCP port 25 if no encryption is needed
}
$mail->isHTML(true);                                    // Use nice HTML format by default, instead of plain text

?>