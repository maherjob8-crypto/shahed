<?php
session_start();
include 'config/database.php';

$from = isset($_GET['from']) ? trim($_GET['from']) : '';
$to = isset($_GET['to']) ? trim($_GET['to']) : '';
$date = isset($_GET['date']) ? $_GET['date'] : '';
$travelers = isset($_GET['travelers']) ? intval($_GET['travelers']) : 1;

$query = "SELECT * FROM trips WHERE seats_available >= $travelers";
if (!empty($from)) {
$query .= " AND from_city LIKE '%$from%'";
}
if (!empty($to)) {
 $query .= " AND to_city LIKE '%$to%'";
}
if (!empty($date)) {
$query .= " AND DATE(departure_time) = '$date'";
}
$query .= " ORDER BY departure_time ASC";

$result = mysqli_query($conn, $query);
$trips_count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ابحث عن رحلات - SmartBook</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <nav class="nav container">
            <div class="logo">
                <i class="fas fa-bus"></i>
                <span class="logo-text">SmartBook</span>
            </div>
            <ul class="nav-links">
    <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
    <li><a href="search.php" class="active"><i class="fas fa-search"></i> ابحث عن رحلات</a></li>
    <li><a href="my-booking.php"><i class="fas fa-ticket-alt"></i> حجوزاتي</a></li>
    <li><a href="profile.php"><i class="fas fa-user"></i> حسابي</a></li>
    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
</ul>
        </nav>
    </header>
    
    <main class="search-page">
        <div class="container">
            <!-- شريط البحث -->
            <div class="quick-search">
                <div class="quick-search-box">
                    <form class="quick-search-form" method="GET">
                        <div class="search-fields">
                            <div class="field-group">
                                <label><i class="fas fa-map-marker-alt"></i> من</label>
                                <input type="text" name="from" value="<?php echo htmlspecialchars($from); ?>" placeholder="المدينة" class="field-input">
                            </div>
                            <div class="field-group">
                                <label><i class="fas fa-flag"></i> إلى</label>
                                <input type="text" name="to" value="<?php echo htmlspecialchars($to); ?>" placeholder="المدينة" class="field-input">
                            </div>
                            <div class="field-group">
                                <label><i class="fas fa-calendar"></i> التاريخ</label>
                                <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>" class="field-input">
                            </div>
                            <div class="field-group">
                                <label><i class="fas fa-users"></i> المسافرون</label>
                                <select name="travelers" class="field-input">
                                    <?php for($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php if($travelers == $i) echo 'selected'; ?>>
                                        <?php echo $i; ?> مسافر
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="quick-search-btn">
                            <i class="fas fa-search"></i> ابحث عن رحلات
                        </button>
                    </form>
                </div>
            </div>
<div class="search-layout">
                <!-- الشريط الجانبي -->
                <aside class="filters-sidebar">
                    <div class="filters-header">
                        <h3><i class="fas fa-sliders-h"></i> الفلترة</h3>
                        <a href="search.php" class="clear-filters">مسح الكل</a>
                    </div>
                </aside>
                
                <!-- قسم النتائج -->
                <section class="results-section">
                    <div class="results-header">
                        <h2>
                            نتائج البحث: 
                            <span class="route">
                                <?php 
                                if (!empty($from) && !empty($to)) {
                                    echo htmlspecialchars($from) . ' → ' . htmlspecialchars($to);
                                } elseif (!empty($from)) {
                                    echo 'من ' . htmlspecialchars($from);
                                } elseif (!empty($to)) {
                                    echo 'إلى ' . htmlspecialchars($to);
                                } else {
                                    echo 'جميع الرحلات';
                                }
                                ?>
                            </span>
                        </h2>
                        <p class="results-count"><?php echo $trips_count; ?> رحلات متاحة</p>
                    </div>
                    
                    <!-- نتائج الرحلات -->
                    <div class="trip-results">
                        <?php if ($trips_count > 0): ?>
                            <?php while($trip = mysqli_fetch_assoc($result)): ?>
                            <div class="trip-card">
                                <div class="trip-header">
                                    <div class="company-info">
                                        <div class="company-logo">🚌</div>
                                        <div class="company-details">
                                            <h3><?php echo htmlspecialchars($trip['bus_company']); ?></h3>
                                        </div>
                                    </div>
                                    <div class="trip-price">
                                        <span class="price"><?php echo number_format($trip['price']); ?> ل.س</span>
                                    </div>
                                </div>
                                
                                <div class="trip-details">
                                    <div class="route-info">
                                        <div class="departure">
                                            <strong><?php echo date('H:i', strtotime($trip['departure_time'])); ?></strong>
                                            <span><?php echo htmlspecialchars($trip['from_city']); ?></span>
                                        </div>
                                        <div class="duration">
                                            <i class="fas fa-clock"></i>
                                            <span>
                                                <?php
                                                $start = new DateTime($trip['departure_time']);
                                                $end = new DateTime($trip['arrival_time']);
                                                $diff = $start->diff($end);
                                                echo $diff->h . ' ساعات';
                                                ?>
                                            </span>
                                        </div>
                                        <div class="arrival">
                                            <strong><?php echo date('H:i', strtotime($trip['arrival_time'])); ?></strong>
                                            <span><?php echo htmlspecialchars($trip['to_city']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0): ?>
    <!-- مسجل دخول - يروح على صفحة الحجز مباشرة -->
    <a href="booking.php?trip_id=<?php echo $trip['id']; ?>" class="select-trip-btn">
        اختر المقعد <i class="fas fa-arrow-left"></i>
    </a>
<?php else: ?>
    <!-- غير مسجل - يروح على صفحة تسجيل الدخول أولاً -->
    <a href="login.php?redirect=booking&trip_id=<?php echo $trip['id']; ?>" class="select-trip-btn">
        سجل دخول أولاً <i class="fas fa-sign-in-alt"></i>
    </a>
<?php endif; ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="no-results">
                                <i class="fas fa-bus-slash"></i>
                                <h3>لم يتم العثور على رحلات</h3>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
<?php mysqli_close($conn); ?>