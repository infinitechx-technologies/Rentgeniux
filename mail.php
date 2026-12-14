
<?php
require_once __DIR__ . '/config/env.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /** -----------------------------
     *  reCAPTCHA Validation
     *  ----------------------------- */
    $recaptchaSecret   = (string)rg_env('RECAPTCHA_SECRET_KEY', '');
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

    $verify = file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify?secret={$recaptchaSecret}&response={$recaptchaResponse}"
    );
    $captchaSuccess = json_decode($verify);

    if (!$captchaSuccess->success) {
        http_response_code(400);
        echo "⚠️ reCAPTCHA verification failed. Please try again.";
        exit;
    }

    /** -----------------------------
     *  Input Sanitization
     *  ----------------------------- */
    $name       = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email      = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone      = htmlspecialchars(trim($_POST['phone'] ?? ''));
    // $countryIso = strtoupper(htmlspecialchars(trim($_POST['country_iso'] ?? '')));
    $countryName = htmlspecialchars(trim($_POST['country_name'] ?? ''));


    /** -----------------------------
     *  Server-side Validation
     *  ----------------------------- */
    if (empty($name) || empty($email) || empty($phone)) {
        http_response_code(400);
        echo "⚠️ All fields are required.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "⚠️ Invalid email address.";
        exit;
    }

    if (!preg_match('/^\+?[0-9]{8,20}$/', $phone)) {
        http_response_code(400);
        echo "⚠️ Invalid phone number.";
        exit;
    }

    /** -----------------------------
     *  Email Sending
     *  ----------------------------- */
    $to      = "bde@theinfinitechx.com, baskar@theinfinitechx.com";
    $subject = "New Lead From RentGenuix";

    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; }
            .container { max-width: 600px; margin: auto; background: #ffffff; border-radius: 8px; padding: 20px; border: 1px solid #ddd; }
            h2 { color: #333333; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
            .info { margin: 15px 0; }
            .label { font-weight: bold; color: #555555; }
            .value { margin-left: 10px; color: #222222; }
            .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
        </style>
    </head>
    <body>
        <div class='container'> 
            <h2>New Lead From RentGenuix</h2>
            <div class='info'><span class='label'>Name:</span> <span class='value'>{$name}</span></div>
            <div class='info'><span class='label'>Email:</span> <span class='value'>{$email}</span></div>
            <div class='info'><span class='label'>Phone:</span> <span class='value'>{$phone}</span></div>
           <div class='info'><span class='label'>Country:</span> <span class='value'>{$countryName}</span></div>

       <div class='footer'>This enquiry was submitted via your website form.</div>
        </div>
    </body>
    </html>
    ";

    $headers  = "From: <no-reply@theinfinitechx.com>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    if (mail($to, $subject, $message, $headers)) {
        http_response_code(200);
        echo "✅ Message sent successfully!";
    } else {
        http_response_code(500);
        echo "❌ Message delivery failed...";
    }
}
?>




