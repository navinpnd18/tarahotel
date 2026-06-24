<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Manually loading the files
require_once APPPATH . 'third_party/phpmailer/Exception.php';
require_once APPPATH . 'third_party/phpmailer/PHPMailer.php';
require_once APPPATH . 'third_party/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Email_service
{

	public function send_mail($to, $subject, $message)
	{
		$mail = new PHPMailer(true);
		try {
			// Server settings
			$mail->isSMTP();
			$mail->Host       = 'smtp.gmail.com';
			$mail->SMTPAuth   = true;
			$mail->Username   = 'navinpnd18@gmail.com';
			$mail->Password   = 'cnsf czbr gken bagh'; // Use your 16-digit App Password
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$mail->Port       = 587;

			// Recipients
			$mail->setFrom('navinpnd18@gmail.com', 'Tara Hotel');
			$mail->addAddress($to);

			// Content
			$mail->isHTML(true);
			$mail->Subject = $subject;
			$mail->Body    = $message;

			$mail->send();
			return true;
		} catch (Exception $e) {
			return false;
		}
	}
}
