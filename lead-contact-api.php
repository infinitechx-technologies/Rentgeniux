<?php
/**
 * RentGeniux — Lead Contact OTP & Submission API
 * Handles: send_otp, verify_otp, submit_lead
 */
declare(strict_types=1);

ini_set('display_errors', '0');
session_start();
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/vendor/phpmailer/src/Exception.php';
require_once __DIR__ . '/vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

$mailConfig = require __DIR__ . '/config/mail-config.php';
$dbConfig   = require __DIR__ . '/config/db-config.php';

function saveLeadToDatabase(array $dbConfig, string $name, string $phone, string $email, string $message): ?int {
    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $dbConfig['host'],
            (int)$dbConfig['port'],
            $dbConfig['dbname'],
            $dbConfig['charset']
        );
        $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $stmt = $pdo->prepare(
            'INSERT INTO lead_enquiries (name, phone, email, message, email_verified, ip_address, user_agent)
             VALUES (:name, :phone, :email, :message, 1, :ip_address, :user_agent)'
        );
        $stmt->execute([
            ':name'       => $name,
            ':phone'      => $phone,
            ':email'      => $email,
            ':message'    => $message,
            ':ip_address' => substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            ':user_agent' => substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);

        return (int)$pdo->lastInsertId();
    } catch (Throwable $e) {
        error_log('RentGeniux DB Error: ' . $e->getMessage());
        return null;
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$action = trim((string)($_POST['action'] ?? ''));

function respond(int $status, bool $ok, string $message): void {
    http_response_code($status);
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

function sendHtmlMail(array|string $to, string $subject, string $htmlBody, ?string $replyTo = null): bool {
    global $mailConfig;

    if (empty($mailConfig['smtp_username']) || empty($mailConfig['smtp_password'])) {
        error_log('RentGeniux Mail Error: SMTP username/password not configured in config/mail-config.php');
        return false;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $mailConfig['smtp_host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailConfig['smtp_username'];
        $mail->Password   = $mailConfig['smtp_password'];
        $mail->Port       = (int)$mailConfig['smtp_port'];
        $mail->SMTPSecure = ($mailConfig['smtp_encryption'] === 'ssl')
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;

        $mail->CharSet = 'UTF-8';
        $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']);

        foreach ((array)$to as $recipient) {
            $recipient = trim((string)$recipient);
            if ($recipient !== '') {
                $mail->addAddress($recipient);
            }
        }

        if ($replyTo !== null && $replyTo !== '') {
            $mail->addReplyTo($replyTo);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = trim(strip_tags($htmlBody));

        return $mail->send();
    } catch (MailException $e) {
        error_log('RentGeniux PHPMailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}

/* =========================================================================
   1. SEND OTP
   ========================================================================= */
if ($action === 'send_otp') {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(400, false, 'Please enter a valid email address.');
    }

    $now = time();
    $lastSent = (int)($_SESSION['lead_otp_sent_at'] ?? 0);
    if ($lastSent > 0 && ($now - $lastSent) < 30) {
        $wait = 30 - ($now - $lastSent);
        respond(429, false, "Please wait {$wait} seconds before requesting another OTP.");
    }

    $otp = (string)random_int(100000, 999999);
    $_SESSION['lead_otp_hash']     = password_hash($otp, PASSWORD_DEFAULT);
    $_SESSION['lead_otp_email']    = $email;
    $_SESSION['lead_otp_expires']  = $now + 600; // 10 minutes
    $_SESSION['lead_otp_sent_at']  = $now;
    $_SESSION['lead_otp_attempts'] = 0;
    unset($_SESSION['lead_verified_email'], $_SESSION['lead_verified_at']);

    $subject = 'Your RentGeniux Verification Code';
    $body = "
    <html>
    <body style='font-family: Arial, sans-serif; background:#f7f8fc; padding:24px;'>
      <div style='max-width:520px; margin:auto; background:#ffffff; border-radius:12px; padding:28px; border:1px solid #e2e5f1;'>
        <h2 style='margin:0 0 12px; color:#121629;'>Verify your email address</h2>
        <p style='color:#4a5270; font-size:15px; line-height:1.6;'>
          Use the 6-digit verification code below to complete your RentGeniux enquiry. This code expires in 10 minutes.
        </p>
        <div style='margin:22px 0; padding:16px; text-align:center; background:#eef0fa; border-radius:10px; font-size:30px; font-weight:700; letter-spacing:8px; color:#4b56b2;'>
          {$otp}
        </div>
        <p style='color:#646d8a; font-size:12px; margin:0;'>If you did not request this code, you can safely ignore this email.</p>
      </div>
    </body>
    </html>";

    if (!sendHtmlMail($email, $subject, $body)) {
        respond(500, false, 'Unable to send verification email right now. Please try again.');
    }

    respond(200, true, 'Verification code sent to your email.');
}

/* =========================================================================
   2. VERIFY OTP
   ========================================================================= */
if ($action === 'verify_otp') {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $otp   = preg_replace('/\D/', '', (string)($_POST['otp'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($otp) !== 6) {
        respond(400, false, 'Please enter a valid 6-digit verification code.');
    }

    $storedHash  = $_SESSION['lead_otp_hash'] ?? '';
    $storedEmail = $_SESSION['lead_otp_email'] ?? '';
    $expires     = (int)($_SESSION['lead_otp_expires'] ?? 0);
    $attempts    = (int)($_SESSION['lead_otp_attempts'] ?? 0);

    if (!$storedHash || $storedEmail !== $email) {
        respond(400, false, 'No active verification code for this email. Please request a new OTP.');
    }

    if (time() > $expires) {
        unset($_SESSION['lead_otp_hash'], $_SESSION['lead_otp_email'], $_SESSION['lead_otp_expires']);
        respond(400, false, 'Verification code has expired. Please request a new OTP.');
    }

    if ($attempts >= 5) {
        unset($_SESSION['lead_otp_hash'], $_SESSION['lead_otp_email'], $_SESSION['lead_otp_expires']);
        respond(429, false, 'Too many incorrect attempts. Please request a new OTP.');
    }

    if (!password_verify($otp, $storedHash)) {
        $_SESSION['lead_otp_attempts'] = $attempts + 1;
        respond(400, false, 'Invalid verification code. Please check and try again.');
    }

    $_SESSION['lead_verified_email'] = $email;
    $_SESSION['lead_verified_at']    = time();
    unset($_SESSION['lead_otp_hash'], $_SESSION['lead_otp_email'], $_SESSION['lead_otp_expires'], $_SESSION['lead_otp_attempts']);

    respond(200, true, 'Email verified successfully.');
}

/* =========================================================================
   3. SUBMIT LEAD
   ========================================================================= */
if ($action === 'submit_lead') {
    $name    = trim((string)($_POST['name'] ?? ''));
    $phone   = trim((string)($_POST['phone'] ?? ''));
    $email   = strtolower(trim((string)($_POST['email'] ?? '')));
    $message = trim((string)($_POST['message'] ?? ''));

    if ($name === '' || $phone === '' || $email === '' || $message === '') {
        respond(400, false, 'All fields are required.');
    }

    // US Phone Number Validation (10-digit NANP)
    $digits = preg_replace('/\D/', '', $phone);
    if (strlen($digits) === 11 && str_starts_with($digits, '1')) {
        $digits = substr($digits, 1);
    }
    if (!preg_match('/^[2-9]\d{2}[2-9]\d{6}$/', $digits)) {
        respond(400, false, 'Please enter a valid 10-digit US phone number.');
    }
    $formattedPhone = sprintf('+1 (%s) %s-%s', substr($digits, 0, 3), substr($digits, 3, 3), substr($digits, 6, 4));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(400, false, 'Please enter a valid email address.');
    }

    // Enforce server-side OTP verification
    $verifiedEmail = $_SESSION['lead_verified_email'] ?? '';
    $verifiedAt    = (int)($_SESSION['lead_verified_at'] ?? 0);
    if ($verifiedEmail !== $email || (time() - $verifiedAt) > 1200) {
        respond(403, false, 'Email OTP verification is required before submitting.');
    }

    $msgLen = function_exists('mb_strlen') ? mb_strlen($message) : strlen($message);
    if ($msgLen > 1000) {
        respond(400, false, 'Message must be 1000 characters or fewer.');
    }

    $safeName    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $safeEmail   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safePhone   = htmlspecialchars($formattedPhone, ENT_QUOTES, 'UTF-8');
    $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    // 1. Save verified lead into MySQL database
    $leadId = saveLeadToDatabase($dbConfig, $name, $formattedPhone, $email, $message);
    if ($leadId === null) {
        respond(500, false, 'Unable to save your enquiry to the database. Please ensure the rentgeniux database and lead_enquiries table exist.');
    }

    // 2. Send lead notification email to team (lead_recipients)
    $to      = $mailConfig['lead_recipients'];
    $subject = "New Verified Lead (#{$leadId}) — RentGeniux";
    $body    = "
    <html>
    <body style='font-family: Arial, sans-serif; background:#f7f8fc; padding:24px;'>
      <div style='max-width:600px; margin:auto; background:#ffffff; border-radius:12px; padding:28px; border:1px solid #e2e5f1;'>
        <h2 style='margin:0 0 18px; color:#4b56b2; border-bottom:1px solid #e2e5f1; padding-bottom:12px;'>New Verified Lead (#{$leadId}) — RentGeniux</h2>
        <p style='margin:10px 0;'><strong>Name:</strong> {$safeName}</p>
        <p style='margin:10px 0;'><strong>Phone (US):</strong> {$safePhone}</p>
        <p style='margin:10px 0;'><strong>Email (OTP Verified):</strong> {$safeEmail}</p>
        <p style='margin:14px 0 6px;'><strong>Message:</strong></p>
        <div style='background:#f7f8fc; border-radius:8px; padding:14px; color:#121629; line-height:1.6;'>{$safeMessage}</div>
        <p style='margin-top:20px; font-size:12px; color:#646d8a;'>Submitted via the RentGeniux direct lead contact form.</p>
      </div>
    </body>
    </html>";

    $teamSent = sendHtmlMail($to, $subject, $body, $email);

    // 3. Send Thank-You confirmation email to the submitted user
    $thanksSubject = 'Thank you for contacting RentGeniux!';
    $thanksBody    = "
    <html>
    <body style='font-family: Arial, sans-serif; background:#f7f8fc; padding:24px;'>
      <div style='max-width:600px; margin:auto; background:#ffffff; border-radius:12px; padding:28px; border:1px solid #e2e5f1;'>
        <h2 style='margin:0 0 12px; color:#4b56b2;'>Thank you for reaching out, {$safeName}!</h2>
        <p style='color:#4a5270; font-size:15px; line-height:1.6;'>
          We have received your enquiry (Reference <strong>#{$leadId}</strong>). Our team will review your message and get back to you shortly.
        </p>
        <div style='margin:18px 0; background:#f7f8fc; border-radius:8px; padding:14px; border:1px solid #e2e5f1;'>
          <p style='margin:0 0 6px; font-size:13px; color:#646d8a;'><strong>Your Submitted Details:</strong></p>
          <p style='margin:4px 0; font-size:14px; color:#121629;'><strong>Phone:</strong> {$safePhone}</p>
          <p style='margin:4px 0; font-size:14px; color:#121629;'><strong>Message:</strong> {$safeMessage}</p>
        </div>
        <p style='margin-top:20px; font-size:12px; color:#646d8a;'>Best regards,<br><strong>RentGeniux Team</strong></p>
      </div>
    </body>
    </html>";

    $userSent = sendHtmlMail($email, $thanksSubject, $thanksBody);

    if (!$teamSent || !$userSent) {
        respond(500, false, 'Your enquiry was saved, but one or more notification emails failed to send. Please check SMTP logs.');
    }

    unset($_SESSION['lead_verified_email'], $_SESSION['lead_verified_at']);
    respond(200, true, 'Thank you! Your enquiry has been submitted successfully. A confirmation email has been sent to your inbox.');
}

respond(400, false, 'Invalid request action.');
