<?php
session_start();
include 'config/database.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// جلب بيانات المستخدم
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// إذا تم إرسال نموذج التحديث
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    // تحديث البيانات
    $update_query = "UPDATE users SET name = '$name', phone = '$phone' WHERE id = $user_id";
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['user_name'] = $name;
        $success = "تم تحديث البيانات بنجاح!";
        
        // إعادة جلب البيانات المحدثة
        $user_result = mysqli_query($conn, $user_query);
        $user = mysqli_fetch_assoc($user_result);
    } else {
        $error = "حدث خطأ أثناء تحديث البيانات: " . mysqli_error($conn);
    }
}

// حساب إحصائيات المستخدم
$stats_query = "SELECT 
    COUNT(*) as total_bookings,
    COALESCE(SUM(total_price), 0) as total_spent,
    COALESCE(SUM(seats_booked), 0) as total_seats
FROM bookings 
WHERE user_id = $user_id AND status = 'confirmed'";

$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي - SmartBook</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- الهيدر -->
    <header class="header">
        <nav class="nav container">
            <div class="logo">
                <i class="fas fa-bus"></i>
                <span class="logo-text">SmartBook</span>
            </div>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="search.php"><i class="fas fa-search"></i> ابحث عن رحلات</a></li>
                <li><a href="my-booking.php"><i class="fas fa-ticket-alt"></i> حجوزاتي</a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user"></i> حسابي</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
            </ul>
        </nav>
    </header>

    <!-- المحتوى الرئيسي -->
    <main class="profile-page">
        <div class="profile-container">
            <!-- الشريط الجانبي -->
            <div class="profile-sidebar">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                
                <h2 class="profile-name"><?php echo htmlspecialchars($user['name']); ?></h2>
                <p class="profile-email"><?php echo htmlspecialchars($user['email']); ?></p>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-label">الحجوزات</span>
                        <span class="stat-value"><?php echo $stats['total_bookings']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">إجمالي الإنفاق</span>
                        <span class="stat-value"><?php echo number_format($stats['total_spent']); ?> SYP</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">المقاعد المحجوزة</span>
<span class="stat-value"><?php echo $stats['total_seats']; ?></span>
                    </div>
                </div>
                
                <p class="member-since">
                    <i class="fas fa-calendar-alt"></i>
                    عضو منذ <?php echo date('Y-m-d', strtotime($user['created_at'])); ?>
                </p>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="profile-content">
                <!-- رسائل التنبيه -->
                <?php if(isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $success; ?></span>
                </div>
                <?php endif; ?>
                
                <?php if(isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
                <?php endif; ?>

                <!-- قسم البيانات الشخصية -->
                <section class="profile-section">
                    <div class="section-header">
                        <i class="fas fa-user-edit"></i>
                        <h2>البيانات الشخصية</h2>
                    </div>
                    
                    <form method="POST" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">الاسم الكامل</label>
                                <input type="text" id="name" name="name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" id="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                <small style="color: #6B7280; font-size: 0.85rem;">لا يمكن تغيير البريد الإلكتروني</small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">رقم الهاتف</label>
                                <input type="tel" id="phone" name="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="join_date">تاريخ الانضمام</label>
                                <input type="text" id="join_date" class="form-control" 
                                       value="<?php echo date('Y-m-d', strtotime($user['created_at'])); ?>" disabled>
                            </div>
                        </div>
                        
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i> حفظ التغييرات
                        </button>
                    </form>
                </section>

                <!-- قسم تغيير كلمة المرور -->
                <section class="profile-section">
                    <div class="section-header">
                        <i class="fas fa-lock"></i>
                        <h2>تغيير كلمة المرور</h2>
                    </div>
                    
                    <form method="POST" class="password-form">
<div class="form-group">
                            <label for="current_password">كلمة المرور الحالية</label>
                            <input type="password" id="current_password" name="current_password" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">كلمة المرور الجديدة</label>
                            <input type="password" id="new_password" name="new_password" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                        </div>
                        
                        <p class="password-note">
                            <i class="fas fa-info-circle"></i>
                            يجب أن تحتوي كلمة المرور على 8 أحرف على الأقل، وتحتوي على حروف وأرقام
                        </p>
                        
                        <button type="submit" name="change_password" class="btn btn-primary" disabled>
                            <i class="fas fa-key"></i> تغيير كلمة المرور
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <script>
    // تفعيل زر تغيير كلمة المرور عند ملء الحقول
    document.querySelectorAll('#current_password, #new_password, #confirm_password').forEach(input => {
        input.addEventListener('input', function() {
            const current = document.getElementById('current_password').value;
            const newPass = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            const btn = document.querySelector('button[name="change_password"]');
            
            btn.disabled = !(current && newPass && confirm && newPass === confirm);
        });
    });
    </script>
</body>
</html>
<?php
mysqli_close($conn);
?>