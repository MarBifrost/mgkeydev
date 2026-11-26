<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

define('SUBMISSION_LIMIT', 15); // ანტი-სპამ ლიმიტი 15 წამი

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// ანტი-სპამ შემოწმება
if (isset($_SESSION['last_submission_time'])) {
    $timePassed = time() - $_SESSION['last_submission_time'];
    if ($timePassed < SUBMISSION_LIMIT) {
        http_response_code(429);
        echo json_encode([
            'success' => false,
            'message' => 'Too many requests. Please wait before trying again.'
        ]);
        exit;
    }
}

// 📥 მონაცემების მიღება და გაწმენდა
$phone = trim($_POST['phone'] ?? '');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$messageText = trim($_POST['message'] ?? '');

$phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$messageText = htmlspecialchars($messageText, ENT_QUOTES, 'UTF-8');


// ---------------------------------------------------------
// 🚀 ლოგიკა 1: თუ მხოლოდ ტელეფონის ნომერია შევსებული -> მიდის ტელეგრამზე
// ---------------------------------------------------------
if ($phone !== '' && $email === '' && $messageText === '') {

    $botToken = '8990573441:AAGXtruMLJ-XoiTf82VkugW4Cv7TVf62p9w';
    $chatId = '5274262267';

    $telegramMessage = "🔔 ახალი მოთხოვნა საიტიდან (სწრაფი ზარი)\n\n";
    $telegramMessage .= "📞 ტელეფონი: {$phone}";

    $telegramUrl = "https://api.telegram.org/bot{$botToken}/sendMessage";
    $telegramPostData = [
        'chat_id' => $chatId,
        'text' => $telegramMessage
    ];

    // cURL ტელეგრამისთვის
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $telegramUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($telegramPostData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $telegramResult = curl_exec($ch);
    curl_close($ch);

    $telegramSent = false;
    if ($telegramResult !== false) {
        $telegramResponse = json_decode($telegramResult, true);
        $telegramSent = isset($telegramResponse['ok']) && $telegramResponse['ok'] === true;
    }

    if (!$telegramSent) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Telegram sending failed']);
        exit;
    }

    $_SESSION['last_submission_time'] = time();
    echo json_encode(['success' => true, 'message' => 'ტელეფონის ნომერი წარმატებით გაიგზავნა ტელეგრამზე']);
    exit;
}

// ---------------------------------------------------------
// 📧 ლოგიკა 2: თუ შევსებულია მეილის ფორმა -> მიდის ელ-ფოსტაზე
// ---------------------------------------------------------
if ($email !== '' || $messageText !== '') {

    // მეილის ვალიდაცია
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        exit;
    }

    $toEmail = 'contact@mgkey-dev.com';
    $fromEmail = 'contact@mgkey-dev.com';
    $fromName = 'MGkey';

    $displayName = $name ?: 'არ არის მითითებული';
    $displayEmail = $email ?: 'არ არის მითითებული';
    $displayMessage = $messageText ?: 'არ არის მითითებული';

    $emailSubject = "Lead: MGkey Contact Form";

    $emailContent = "
    <html>
    <head>
        <title>New request from MGkey Web Developmen</title>
    </head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #222; background-color: #f5f7fb; padding: 20px;'>
        <div style='max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 28px;'>
            <h3 style='margin-top: 0; color: #06b6d4;'>New Message from Contact Form</h3>
            <p><strong>Name:</strong> {$displayName}</p>
            <p><strong>Email:</strong> {$displayEmail}</p>
            <p><strong>Message:</strong></p>
            <div style='background: #f8fafc; border-left: 4px solid #06b6d4; padding: 14px; border-radius: 6px; white-space: pre-wrap;'>{$displayMessage}</div>
        </div>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: {$fromName} <{$fromEmail}>\r\n";

    if ($email !== '') {
        $headers .= "Reply-To: {$email}\r\n";
    }

    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

    $emailSent = mail($toEmail, $emailSubject, $emailContent, $headers);

    if (!$emailSent) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Email sending failed']);
        exit;
    }

    $_SESSION['last_submission_time'] = time();
    echo json_encode(['success' => true, 'message' => 'შეტყობინება წარმატებით გაიგზავნა ელ-ფოსტაზე']);
    exit;
}

// თუ არცერთი პირობა არ შესრულდა (ცარიელი ფორმა)
http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Missing form data']);
exit;