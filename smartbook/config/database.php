<?php
// smartbook/config/database.php

$host = "localhost";      // السيرفر
$username = "root";       // اسم المستخدم
$password = "";           // كلمة المرور (فارغة في XAMPP)
$dbname = "smartbook_db"; // اسم قاعدة البيانات

// 1. الاتصال بقاعدة البيانات
$conn = mysqli_connect($host, $username, $password, $dbname);

// 2. إذا ما في اتصال أساساً
if (!$conn) {
    die("فشل الاتصال بـ MySQL. تأكدي أن:
    <br>1. XAMPP شغال
    <br>2. MySQL مضغوط عليه Start
    <br>3. الـ Port أخضر");
}

// 3. نحاول نختار قاعدة البيانات
if (!mysqli_select_db($conn, $dbname)) {
    echo "قاعدة البيانات غير موجودة، جاري إنشائها...<br>";
    
    // إنشاء قاعدة البيانات
    if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname")) {
        echo "تم إنشاء قاعدة البيانات '$dbname'<br>";
        mysqli_select_db($conn, $dbname);
        
        // إنشاء الجداول إذا محتاجين
        create_tables($conn);
    } else {
        die("فشل إنشاء قاعدة البيانات: " . mysqli_error($conn));
    }
}

echo "<!-- تم الاتصال بقاعدة البيانات '$dbname' بنجاح -->";
mysqli_set_charset($conn, "utf8");

// دالة لإنشاء الجداول إذا ما موجودة
function create_tables($conn) {
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100),
            email VARCHAR(100),
            password VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS trips (
            id INT AUTO_INCREMENT PRIMARY KEY,
            from_city VARCHAR(50),
            to_city VARCHAR(50),
            departure_time DATETIME,
            arrival_time DATETIME,
            price DECIMAL(10,2),
            bus_company VARCHAR(100),
            seats_available INT DEFAULT 40,
            features TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];
    
    foreach ($tables as $sql) {
        if (!mysqli_query($conn, $sql)) {
            echo "خطأ في إنشاء جدول: " . mysqli_error($conn) . "<br>";
        }
    }
}

// ===== إضافة PDO للشات بوت فقط =====
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // جعل $pdo متاح للشات بوت
    $GLOBALS['pdo'] = $pdo;
    
    echo "<!-- ✅ PDO جاهز للشات بوت -->";
    
} catch(PDOException $e) {
    echo "<!-- ⚠️ PDO غير متاح للشات بوت -->";
}
?>