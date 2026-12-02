<?php
// Sends app emails using the SMTP settings in reporter4_7/config.php.

// Base URL used in emailed links. Set from config, never from the request's
// Host header, so a forged request can't make us email a link to another site.
const APP_URL = 'http://localhost/maan';

function sendLoginLinkEmail(string $to, string $token): bool
{
    // reporter4_7/config.php turns on display_errors; keep this page's setting.
    $displayErrors = ini_get('display_errors');
    require_once __DIR__ . '/reporter4_7/config.php';
    ini_set('display_errors', $displayErrors);

    require_once __DIR__ . '/reporter4_7/PHPMailer/class.phpmailer.php';
    require_once __DIR__ . '/reporter4_7/PHPMailer/class.smtp.php';

    $link = APP_URL . '/verify.php?token=' . urlencode($token);
    $safeLink = htmlspecialchars($link);
    $minutes = LOGIN_TOKEN_MINUTES;

    $mail = new PHPMailer();
    if (USE_SMTP) {
        $mail->IsSMTP();
        $mail->SMTPAuth   = SMTP_AUTH;
        $mail->SMTPSecure = SMTPSECURE;
        $mail->Host       = SMTP_HOST;
        $mail->Port       = SMTP_PORT;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
    }

    $mail->SetFrom(FROM_EMAIL, FROM_NAME);
    $mail->AddAddress($to);
    $mail->Subject = 'Your Music Analyzer sign-in link';
    $mail->MsgHTML(
        "<p>Click the link below to sign in to Music Analyzer and manage your email settings.</p>"
        . "<p><a href=\"$safeLink\">Sign in to Music Analyzer</a></p>"
        . "<p>This link works once and expires in $minutes minutes. "
        . "If you didn't ask to sign in, you can ignore this email.</p>"
    );
    $mail->AltBody = "Sign in to Music Analyzer: $link\n\n"
        . "This link works once and expires in $minutes minutes.";

    if (!$mail->Send()) {
        error_log('Sign-in email failed: ' . $mail->ErrorInfo);
        return false;
    }

    return true;
}
