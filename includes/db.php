<?php
require_once __DIR__ . '/../config.php';

function getDB() {
    // შენიშვნა: database/user/password ახლა config.php-ს კონსტანტებიდან მოდის
    // (წინათ აქ ცალკე, დუბლირებული მნიშვნელობები იყო hardcode-ილი).
    // host განზრახ დარჩა 'localhost' — ეს არის მნიშვნელობა, რომლითაც ბლოგი
    // რეალურად მუშაობს ამჟამად; config.php-ში კი სხვა host ('DB_HOST') წერია
    // (სავარაუდოდ გარედან დასაკავშირებელი მისამართი, არა იგივე სერვერიდან).
    // თუ გინდა, ეს განსხვავება შეგვიძლია ერთმანეთს გავუსწოროთ.
    $host = 'localhost';

    return new PDO(
        "mysql:host=$host;dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
}

function slugify($text) {
    $text = preg_replace('/[^a-zA-Z0-9]+/', '-', $text);
    $text = trim(strtolower($text), '-');
    if ($text === '') {
        $text = 'post';
    }
    return $text . '-' . substr(uniqid(), -5);
}
