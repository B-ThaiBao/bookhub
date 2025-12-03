<?php
// includes/mailer.php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_reset_email(string $to, string $resetUrl): void {
	$mail = new PHPMailer(true);
	try {
		// SMTP
		$mail->isSMTP();
		$mail->Host       = SMTP_HOST;
		$mail->SMTPAuth   = true;
		$mail->Username   = SMTP_USER;
		$mail->Password   = SMTP_PASS;
		$mail->SMTPSecure = SMTP_ENCRYPTION;  // 'tls' or 'ssl'
		$mail->Port       = SMTP_PORT;

		// From / To
		$mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
		$mail->addAddress($to);
		$mail->addReplyTo(SMTP_FROM, SMTP_FROM_NAME);

		// Nội dung
		$mail->CharSet = 'UTF-8';
		$mail->isHTML(true);
		$mail->Subject = 'Bookhub — Reset your password';
		$safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');

		$mail->Body = <<<HTML
		<div style="font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;font-size:16px;color:#2e3f48">
			<p>We received a request to reset your Bookhub password.</p>
			<p>
				Click the button below (valid for <strong>30 minutes</strong>):
			</p>
			<p style="margin:20px 0">
				<a href="{$safeUrl}" style="background:#fcb0b4;color:#1b1b1b;text-decoration:none;padding:12px 18px;border-radius:8px;font-weight:700;display:inline-block">
					Reset your password
				</a>
			</p>
			<p>If the button doesn’t work, paste this link into your browser:</p>
			<p><a href="{$safeUrl}">{$safeUrl}</a></p>
			<hr style="border:none;border-top:1px solid #eee;margin:24px 0">
			<p>If you didn’t request this, you can safely ignore this email.</p>
		</div>
		HTML;

		$mail->AltBody = "We received a request to reset your Bookhub password.\n\n"
			. "Open this link (valid 30 minutes):\n{$resetUrl}\n\n"
			. "If you didn’t request this, ignore this email.";

		$mail->send();
	} catch (Exception $e) {
		error_log('Mailer Error: ' . $mail->ErrorInfo);
		// Tuỳ chọn: ghi log lỗi để debug
		// error_log('Mailer Error: ' . $mail->ErrorInfo);
		// Không ném lỗi ra ngoài để tránh lộ thông tin
	}
}
