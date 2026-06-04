<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

date_default_timezone_set('Asia/Dubai');

function validate_mobile(string $number): bool
{
    return (bool) preg_match('/^[0-9]{6,15}$/', $number);
}

function is_valid_email(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function fail_back(string $message): never
{
    echo '<script>alert(' . json_encode($message) . '); window.history.back();</script>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit_form'])) {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

if (!empty($_POST['preventfromrobo']) || !empty($_POST['preventfromrobo2'])) {
    http_response_code(400);
    echo 'Bot detected';
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$countrycode = trim((string) ($_POST['countrycode'] ?? ''));
$number = trim((string) ($_POST['number'] ?? ''));
$budget = trim((string) ($_POST['budget'] ?? ''));
$prefer = trim((string) ($_POST['prefer'] ?? ''));
$query = trim((string) ($_POST['query'] ?? ''));
$pagename = trim((string) ($_POST['comingfrom'] ?? 'Website'));

if ($name === '' || !is_valid_email($email) || !validate_mobile($number) || $countrycode === '') {
    fail_back('Name, valid email, country code and valid number are required.');
}

$recaptchaSecret = trim((string) (getenv('RECAPTCHA_SECRET') ?: ''));
$recaptchaResponse = trim((string) ($_POST['g-recaptcha-response'] ?? ''));
if ($recaptchaSecret !== '' && $recaptchaResponse !== '') {
    $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
        . rawurlencode($recaptchaSecret) . '&response=' . rawurlencode($recaptchaResponse);
    $raw = @file_get_contents($url);
    $json = $raw ? json_decode($raw, true) : null;
    if (!is_array($json) || empty($json['success'])) {
        fail_back('Captcha verification failed.');
    }
}

$html = "Hi,<br>We have received Enquiry from SISGAIN.AE for: <b>" . htmlspecialchars($pagename) . "</b><br>"
    . "<b>Name:</b> " . htmlspecialchars($name) . "<br>"
    . "<b>Contact:</b> " . htmlspecialchars($countrycode . ' ' . $number) . "<br>"
    . "<b>Email:</b> " . htmlspecialchars($email) . "<br>"
    . ($budget !== '' ? "<b>Budget:</b> " . htmlspecialchars($budget) . "<br>" : '')
    . ($prefer !== '' ? "<b>Prefer to:</b> " . htmlspecialchars($prefer) . "<br>" : '')
    . ($query !== '' ? "<b>Message:</b> " . nl2br(htmlspecialchars($query)) . "<br>" : '')
    . "<b>IP:</b> " . htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "<br>"
    . "<b>Device:</b> " . htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown') . "<br>"
    . "<b>Date:</b> " . date('D-M-Y h:i:s A');

$smtpHost = trim((string) (getenv('SMTP_HOST') ?: ''));
$smtpUser = trim((string) (getenv('SMTP_USERNAME') ?: ''));
$smtpPass = trim((string) (getenv('SMTP_PASSWORD') ?: ''));
$smtpPort = (int) (getenv('SMTP_PORT') ?: 587);
$smtpEncryption = strtolower(trim((string) (getenv('SMTP_ENCRYPTION') ?: 'tls')));
$from = trim((string) (getenv('MAIL_FROM') ?: $smtpUser));
$fromName = trim((string) (getenv('MAIL_FROM_NAME') ?: 'SISGAIN'));
$toList = trim((string) (getenv('MAIL_TO') ?: ''));

if ($smtpHost === '' || $smtpUser === '' || $smtpPass === '' || $from === '' || $toList === '') {
    fail_back('SMTP config missing in .env');
}

$secure = $smtpEncryption === 'ssl' || $smtpEncryption === 'smtps'
    ? PHPMailer::ENCRYPTION_SMTPS
    : PHPMailer::ENCRYPTION_STARTTLS;

$recipients = array_values(array_filter(array_map('trim', explode(',', $toList))));
if ($recipients === []) {
    fail_back('MAIL_TO is invalid.');
}

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass;
    $mail->SMTPSecure = $secure;
    $mail->Port = $smtpPort;

    $mail->setFrom($from, $fromName);
    foreach ($recipients as $recipient) {
        $mail->addAddress($recipient);
    }
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'Enquiry from sisgain.ae: ' . $pagename;
    $mail->Body = $html;
    $mail->send();

    echo '<script>window.location.href="https://sisgain.ae/thankyou"</script>';
    exit;
} catch (Exception $e) {
    fail_back('Message could not be sent. ' . $mail->ErrorInfo);
}

__halt_compiler();


<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// include("connection.php");

date_default_timezone_set("Asia/Calcutta");
// All form validate number and email
function validate_mobile($number)
{
    if ($number != '') {

        return preg_match('/^[0-9]+$/', $number);
    }
}
function isValidEmail($email)
{
    if ($email != "") {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}



if (isset($_POST['contactForm'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $countrycode = $_POST['countrycode'];
    $number = $_POST['number'];
    $budget = $_POST['budget'];
    $prefer = $_POST['prefer'];
    $query = $_POST['query'];
    $pagename = $_POST['comingfrom'];

    // captcha protection code start
    $recaptcha = $_POST['g-recaptcha-response'];
    $secret_key = '6LcxQBAqAAAAADt59sFYElFXxcFj82L4qrT0gatI';
    $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
        . $secret_key . '&response=' . $recaptcha;

    $response = file_get_contents($url);
    $response = json_decode($response);

    if ($response->success == true) {
        // echo '<script>alert("Google reCAPTACHA verified")</script>';
    } else {
        echo '<script>alert("Google reCAPTACHA  not verified")</script>';
        exit();
    }
    // captcha protection code end



    $isNumValid = validate_mobile($number);
    $isemailValid = isValidEmail($email);


    if (isset($_POST['corporateTraining']) && !empty($_POST['corporateTraining'])) {
        echo '<script type="text/JavaScript"> 
      alert("Are you a Human or Bots ");</script>';
        echo '<script> window.location.href="404"</script>';
        die();
    }
    
    
      $ip_address = $_SERVER['REMOTE_ADDR'];
     function getBrowserInfo() {
    $ua = $_SERVER['HTTP_USER_AGENT'];

    if (strpos($ua, 'Chrome') !== false) {
        $browser = 'Chrome';
    } elseif (strpos($ua, 'Firefox') !== false) {
        $browser = 'Firefox';
    } elseif (strpos($ua, 'Safari') !== false) {
        $browser = 'Safari';
    } else {
        $browser = 'Unknown';
    }

    if (strpos($ua, 'Windows') !== false) {
        $os = 'Windows';
    } elseif (strpos($ua, 'Mac') !== false) {
        $os = 'Mac';
    } elseif (strpos($ua, 'Linux') !== false) {
        $os = 'Linux';
    } else {
        $os = 'Unknown';
    }

    return "$browser on $os";
}

$device_info = getBrowserInfo();

    if ($name != "" &&  isset($isemailValid) && isset($isNumValid) && $isNumValid != 0 && $countrycode != 0) {
        $html = " Hi," . "<br>" . "We have received Enquiry from SISGAIN.AE for : " . $pagename . "<br>" . "<b> Name : </b>" . $name  . "<br>" . "<b> Contact No :  </b> " . $countrycode . " " . $number . "<br>" . "<b> Email :  </b> " . $email . "<br>" . "<b> Budget :  </b> " . $budget . "<br>" . "<b> Prefer to :  </b> " . $prefer . "<br>" . "<b> Message :  </b> " . $query . "<br>" .  "<b> IP Address : </b> " . $_SERVER['REMOTE_ADDR'] . "<br><b> Device : </b> " . strtolower($_SERVER["HTTP_USER_AGENT"]) . "<br><b> Date : </b> " . date('D-M-Y  h-i-s A');
        
  

        // $data_insert = "INSERT INTO enquiries(name, email, country_code, phone_number, budget, prefer, query, page_name, domain_name, ip_address, device_info) VALUES ('$name','$email','$countrycode', '$number', '$budget', '$prefer', '$query', '$pagename', 'SISGAIN.AE', '$ip_address','$device_info')";
        // $result = mysqli_query($conn, $data_insert);
        
    } else {
        echo '<script type="text/JavaScript"> 
          alert("Name, Number, Email, Budget and Prefer fields are mandatory" );history.back();
      </script>';
    }


    // Send email
    $mail = new PHPMailer(true);
    try {
       
      $mail->isSMTP();
      $mail->Host       = 'smtp.gmail.com';
      $mail->SMTPAuth   = true;
      $mail->Username   = 'training@kvch.in';
      $mail->Password   = 'siyy qdur lshe cxhl';
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port = 587;


      $mail->setFrom('hello@sisgain.ae', 'SISGAIN');
      $mail->addAddress('v.arora@sisgain.com');
      $mail->addReplyTo('hello@sisgain.ae');

        $mail->isHTML(true);
        $mail->Subject = 'Enquiry from sisgain.ae : ' . $pagename;
        $mail->Body    = $html;
        $mail->send();
        echo '<script> window.location.href="thankyou"</script>';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>