<?php
$host = 'fdb1034.awardspace.net';
$dbname = 'library_db';
$username = '4730538_wtn';
$password = 'ayhfhRA6563@';

try {
    // تأكد أن الاسم هنا هو $conn
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("فشل الاتصال: " . $e->getMessage());
}
?>