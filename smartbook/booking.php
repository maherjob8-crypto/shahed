<?php
session_start();
include 'config/database.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// جلب معرف الرحلة من الرابط
$trip_id = isset($_GET['trip_id']) ? intval($_GET['trip_id']) : 0;

if ($trip_id <= 0) {
    die("لم يتم اختيار رحلة. الرجاء اختيار رحلة أولاً من صفحة البحث.");
}
$stmt = mysqli_prepare($conn, "SELECT * FROM trips WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $trip_id);
mysqli_stmt_execute($stmt);
$trip_result = mysqli_stmt_get_result($stmt);
// جلب بيانات الرحلة
$trip_query = "SELECT * FROM trips WHERE id = $trip_id";
$trip_result = mysqli_query($conn, $trip_query);

if (!$trip_result || mysqli_num_rows($trip_result) == 0) {
    die("الرحلة غير موجودة.");
}

$trip = mysqli_fetch_assoc($trip_result);

// معالجة الحجز
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_booking'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $seats = intval($_POST['seats']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    // التحقق من البيانات
    if (empty($full_name) || empty($phone) || empty($email) || $seats < 1) {
        $error = "الرجاء ملء جميع الحقول المطلوبة";
    } elseif ($seats > $trip['seats_available']) {
        $error = "عدد المقاعد المطلوبة غير متاح. المقاعد المتاحة: " . $trip['seats_available'];
    } else {
        // حساب السعر الإجمالي
       $service_fee = 500;
       $total_price = ($trip['price'] * $seats) + 500;
        
        // حفظ الحجز في قاعدة البيانات
        $user_id = $_SESSION['user_id'];
        $booking_sql = "INSERT INTO bookings (
            user_id, 
            trip_id, 
            passenger_name, 
            passenger_email, 
            passenger_phone, 
            seats_booked, 
            total_price, 
            status
        ) VALUES (
            $user_id, 
            $trip_id, 
            '$full_name', 
            '$email', 
            '$phone', 
            $seats, 
            $total_price, 
            'confirmed'
        )";
        
        if (mysqli_query($conn, $booking_sql)) {
            // تحديث المقاعد المتاحة
            $update_seats = "UPDATE trips SET seats_available = seats_available - $seats WHERE id = $trip_id";
            mysqli_query($conn, $update_seats);
            
            $success = "تم تأكيد حجزك بنجاح! رقم الحجز: " . mysqli_insert_id($conn);
        } else {
            $error = "حدث خطأ أثناء الحجز: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartBook - تأكيد الحجز</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cario:wght@300;400;600;700&display=swap">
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
    <li><a href="my-bookings.php"><i class="fas fa-ticket-alt"></i> حجوزاتي</a></li>
    <li><a href="profile.php"><i class="fas fa-user"></i> حسابي</a></li>
    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
</ul>
    </nav>
  </header>
  
  <!-- رسائل الخطأ والنجاح -->
  <?php if (isset($error)): ?>
  <div style="background:#fee; color:#c33; padding:15px; text-align:center;">
       <?php echo $error; ?>
  </div>
  <?php endif; ?>
  
  <?php if (isset($success)): ?>
  <div style="background:#dfd; color:#2a7; padding:15px; text-align:center;">
       <?php echo $success; ?>
  </div>
  <?php endif; ?>
  <!-- محتوى صفحة الحجز -->
  <main class="booking-page">
    <div class="container">
        <div class="booking-container">
            <!-- خطوات الحجز -->
            <div class="booking-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-text">تفاصيل الرحلة</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-text">بيانات المسافر</div>
                </div>
                <div class="step active">
                    <div class="step-number">3</div>
                    <div class="step-text">التأكيد والدفع</div>
                </div>
            </div>
            
            <!-- تفاصيل الرحلة -->
            <section class="trip-details-section">
                <h2><i class="fas fa-route"></i> تفاصيل الرحلة</h2>
                <div class="trip-card-summary">
                    <div class="trip-info">
                        <div class="route-display">
                            <div class="city">
                                <strong><?php echo htmlspecialchars($trip['from_city']); ?></strong>
                                <span>محطة الحجز</span>
                            </div>
                            <div class="duration">
                                <i class="fas fa-arrow-right"></i>
                                <span>
                                    <?php
                                    $departure = new DateTime($trip['departure_time']);
                                    $arrival = new DateTime($trip['arrival_time']);
                                    $interval = $departure->diff($arrival);
                                    echo $interval->h . ' ساعات';
                                    ?>
                                </span>
                            </div>
                            <div class="city">
                                <strong><?php echo htmlspecialchars($trip['to_city']); ?></strong>
                                <span>محطة التحرير</span>
                            </div>
                        </div>
                        <div class="trip-meta">
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><?php echo date('Y-m-d', strtotime($trip['departure_time'])); ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span><?php echo date('H:i', strtotime($trip['departure_time'])); ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-bus"></i>
                                <span><?php echo htmlspecialchars($trip['bus_company']); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="trip-price">
                        <div class="price-display">
                            <span class="price"><?php echo number_format($trip['price']); ?> SYP</span>
                            <span class="price-label">للشخص الواحد</span>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- بيانات المسافر -->
            <form method="POST" action="booking.php?trip_id=<?php echo $trip_id; ?>">
            <section class="passenger-section">
                <h2><i class="fas fa-user"></i> بيانات المسافر</h2>
                <div class="passenger-form">
                    <div class="input-row">
                    <div class="input-group">
                            <label for="fullName">الاسم الكامل</label>
                            <input type="text" id="fullName" name="full_name" placeholder="أدخل الاسم الكامل" 
                                   value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>" required>
                        </div>
                        <div class="input-group">
                            <label for="phone">رقم الهاتف</label>
                            <input type="tel" id="phone" name="phone" placeholder="093xxxxxxx" required>
                        </div>
                    </div>
                    <div class="input-row">
                        <div class="input-group">
                            <label for="email">البريد الإلكتروني</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>" 
                                   placeholder="example@email.com" required>
                        </div>
                        <div class="input-group">
                            <label for="seats">عدد المقاعد</label>
                            <select id="seats" name="seats">
                                <?php for($i = 1; $i <= min(5, $trip['seats_available']); $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?> مقعد</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="notes">ملاحظات إضافية</label>
                        <textarea id="notes" name="notes" placeholder="ملاحظات إضافية" rows="3"></textarea>
                    </div>
                </div>
            </section>
            
            <!-- طريقة الدفع -->
            <section class="payment-section">
                <h2><i class="fas fa-credit-card"></i> طريقة الدفع</h2>
                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cash" checked>
                        <i class="fas fa-money-bill-wave"></i>
                        <span>الدفع نقداً في المحطة</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="card">
                        <i class="fas fa-credit-card"></i>
                        <span>بطاقة ائتمان</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="wallet">
                        <i class="fas fa-wallet"></i>
                        <span>محفظة إلكترونية</span>
                    </label>
                </div>
            </section>
            
            <!-- ملخص الحجز -->
            <section class="booking-summary">
                <h2><i class="fas fa-receipt"></i> ملخص الحجز</h2>
                <div class="summary-details">
                    <div class="summary-row">
                        <span>سعر التذكرة (لكل مقعد)</span>
                        <span><?php echo number_format($trip['price']); ?> SYP</span>
                    </div>
                    <div class="summary-row">
                        <span>رسوم الخدمة</span>
                        <span>500 SYP</span>
                    </div>
                    <div class="summary-row total">
                        <strong>المبلغ الإجمالي</strong>
                        <strong class="total-price" id="totalPrice">
                        <?php echo number_format($trip['price'] + 500); ?> SYP
                        </strong>
                    </div>
                </div>
                <div class="booking-actions">
                    <button type="button" class="back-btn" onclick="window.history.back()">
                        <i class="fas fa-arrow-right"></i> العودة
                    </button>
                    <button type="submit" name="confirm_booking" class="confirm-btn">
                        <i class="fas fa-lock"></i> تأكيد الحجز والدفع
                    </button>
                </div>
            </section>
            </form>
        </div>
    </div>
  </main>
  
  <script>
  // تحديث السعر عند تغيير عدد المقاعد
  document.getElementById('seats').addEventListener('change', function() {
      const seatPrice = <?php echo $trip['price']; ?>;
      const seats = parseInt(this.value);
      const serviceFee = 500;
      const total = (seatPrice * seats) + serviceFee;
      document.getElementById('totalPrice').textContent = 
          new Intl.NumberFormat().format(total) + ' SYP';
  });
  </script>
</body>
</html>
<?php
mysqli_close($conn);
?>