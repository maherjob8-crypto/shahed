<?php
// smartbook/test.php

// 1. تجربة الاتصال
echo "<h2> اختبار اتصال قاعدة البيانات</h2>";

require_once 'config/database.php';

echo "<p style='color: green;'> تم تحميل ملف الاتصال بنجاح</p>";

// 2. تجربة استعلام بسيط
$sql = "SHOW TABLES";
$result = mysqli_query($conn, $sql);

echo "<h3> الجداول الموجودة:</h3>";
echo "<ul>";

if ($result) {
    $table_count = 0;
    while ($row = mysqli_fetch_array($result)) {
        echo "<li>" . $row[0] . "</li>";
        $table_count++;
    }
    
    if ($table_count == 0) {
        echo "<li style='color: orange;'> لا توجد جداول بعد</li>";
    } else {
        echo "<p>عدد الجداول: <strong>$table_count</strong></p>";
    }
} else {
    echo "<li style='color: red;'> خطأ في جلب الجداول</li>";
}

echo "</ul>";

// 3. تجربة جلب الرحلات
echo "<h3> الرحلات في قاعدة البيانات:</h3>";

$sql2 = "SELECT * FROM trips LIMIT 5";
$result2 = mysqli_query($conn, $sql2);

if ($result2 && mysqli_num_rows($result2) > 0) {
    echo "<table border='1' style='width: 100%;'>";
    echo "<tr><th>من</th><th>إلى</th><th>السعر</th><th>الشركة</th></tr>";
    
    while ($trip = mysqli_fetch_assoc($result2)) {
        echo "<tr>";
        echo "<td>" . $trip['from_city'] . "</td>";
        echo "<td>" . $trip['to_city'] . "</td>";
        echo "<td>" . $trip['price'] . " ل.س</td>";
        echo "<td>" . $trip['bus_company'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    $trip_count = mysqli_num_rows($result2);
    echo "<p>عدد الرحلات المعروضة: <strong>$trip_count</strong></p>";
} else {
    echo "<p style='color: orange;'> لا توجد رحلات في قاعدة البيانات</p>";
}

// 4. إغلاق الاتصال
mysqli_close($conn);
echo "<p style='color: green;'> تم إغلاق الاتصال</p>";

echo "<hr>";
echo "<h3> الخطوة التالية:</h3>";
echo "<p>1.  <a href='search.php'>search.php</a></p>";
echo "<p>2.  <code>require_once 'config/database.php';</code> في البداية</p>";
?>