<?php
session_start();
include 'config/database.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'المستخدم';

// جلب حجوزات المستخدم
$bookings_query = "SELECT 
    b.id as booking_id,
    b.booking_date,
    b.seats_booked,
    b.total_price,
    b.status,
    b.payment_method,
    t.from_city,
    t.to_city,
    t.departure_time,
    t.arrival_time,
    t.bus_company,
    t.price as trip_price
FROM bookings b
JOIN trips t ON b.trip_id = t.id
WHERE b.user_id = $user_id
ORDER BY b.booking_date DESC";

$bookings_result = mysqli_query($conn, $bookings_query);
$total_bookings = mysqli_num_rows($bookings_result);

// حساب الإحصائيات
$confirmed_count = 0;
$total_spent = 0;
while($booking = mysqli_fetch_assoc($bookings_result)) {
    if($booking['status'] == 'confirmed') $confirmed_count++;
    $total_spent += $booking['total_price'];
}
mysqli_data_seek($bookings_result, 0); // إعادة المؤشر
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجوزاتي - SmartBook</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- header -->
    <header class="header">
        <nav class="nav container">
            <div class="logo">
                <i class="fas fa-bus"></i>
                <span class="logo-text">SmartBook</span>
            </div>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="search.php"><i class="fas fa-search"></i> ابحث عن رحلات</a></li>
                <li><a href="my-bookings.php" class="active"><i class="fas fa-ticket-alt"></i> حجوزاتي</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> حسابي</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1><i class="fas fa-ticket-alt"></i> حجوزاتي</h1>
                <p class="welcome-text">مرحباً <?php echo htmlspecialchars($user_name); ?>، هذه جميع حجوزاتك</p>
            </div>

            <!-- إحصائيات سريعة -->
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>إجمالي الحجوزات</h3>
                        <p class="stat-number"><?php echo $total_bookings; ?></p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>الحجوزات المؤكدة</h3>
                        <p class="stat-number"><?php echo $confirmed_count; ?></p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3>إجمالي المنصرف</h3>
                        <p class="stat-number"><?php echo number_format($total_spent); ?> SYP</p>
                    </div>
                </div>
            </div>
            <!-- قائمة الحجوزات -->
            <div class="bookings-section">
                <h2><i class="fas fa-list"></i> قائمة الحجوزات</h2>
                
                <?php if($total_bookings > 0): ?>
                <div class="bookings-table-container">
                    <table class="bookings-table">
                        <thead>
                            <tr>
                                <th>رقم الحجز</th>
                                <th>الرحلة</th>
                                <th>التاريخ والوقت</th>
                                <th>عدد المقاعد</th>
                                <th>المبلغ</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($booking = mysqli_fetch_assoc($bookings_result)): ?>
                            <tr>
                                <td>#<?php echo $booking['booking_id']; ?></td>
                                <td>
                                    <div class="trip-info">
                                        <strong><?php echo htmlspecialchars($booking['from_city']); ?> → <?php echo htmlspecialchars($booking['to_city']); ?></strong>
                                        <small><?php echo htmlspecialchars($booking['bus_company']); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <?php echo date('Y-m-d', strtotime($booking['departure_time'])); ?>
                                    <br>
                                    <small><?php echo date('H:i', strtotime($booking['departure_time'])); ?></small>
                                </td>
                                <td><?php echo $booking['seats_booked']; ?> مقعد</td>
                                <td><?php echo number_format($booking['total_price']); ?> SYP</td>
                                <td>
                                    <span class="status-badge status-<?php echo $booking['status']; ?>">
                                        <?php 
                                        $status_text = [
                                            'confirmed' => 'مؤكد',
                                            'pending' => 'قيد الانتظار',
                                            'cancelled' => 'ملغي'
                                        ];
                                        echo $status_text[$booking['status']] ?? $booking['status'];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="booking-details.php?id=<?php echo $booking['booking_id']; ?>" class="btn btn-view">
                                            <i class="fas fa-eye"></i> عرض
                                        </a>
                                        <?php if($booking['status'] == 'confirmed' || $booking['status'] == 'pending'): ?>
                                        <button class="btn btn-cancel" onclick="cancelBooking(<?php echo $booking['booking_id']; ?>)">
                                            <i class="fas fa-times"></i> إلغاء
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                    <i class="fas fa-ticket-alt fa-3x"></i>
                    <h3>لا توجد حجوزات</h3>
                    <p>لم تقم بأي حجوزات بعد. ابدأ بالبحث عن رحلة!</p>
                    <a href="search.php" class="btn btn-primary">
                        <i class="fas fa-search"></i> ابحث عن رحلة
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!--الفوتراً) -->
    <footer class="footer">
        <div class="container">
            <p>© 2026 SmartBook. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script>
    function cancelBooking(bookingId) {
        if(confirm('هل أنت متأكد من إلغاء هذا الحجز؟')) {
            window.location.href = 'cancel-booking.php?id=' + bookingId;
        }
    }
    </script>
</body>
</html>
<?php
mysqli_close($conn);
?>