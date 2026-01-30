<?php
session_start();
include 'config/database.php';

$error = '';
$success = '';

//  إنشاء حساب جديد 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['signup_email']);
    $password = $_POST['signup_password'];
    
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "الرجاء ملء جميع الحقول";
    } else {
        $full_name = $first_name . ' ' . $last_name;
        $hashed_password = md5($password); // تشفير بسيط
        
        $sql = "INSERT INTO users (name, email, password) 
                VALUES ('$full_name', '$email', '$hashed_password')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "تم إنشاء الحساب بنجاح!";
        } else {
            $error = "خطأ: " . mysqli_error($conn);
        }
    }
}

// ===== تسجيل الدخول =====
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "الرجاء ملء جميع الحقول";
    } else {
        $hashed_password = md5($password);
        $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$hashed_password'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $success = "تم تسجيل الدخول بنجاح!";
            header("refresh:2; url=index.php");
        } else {
            $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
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
    <title>SmartBook - تسجيل الدخول</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- font awesom -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cario:wght@300;400;600;700&display=swap">
</head>
<body>
    <!--الهيدر -->
    <header class="header">
        <nav class="nav container">
         <div class="logo">
            <i class="fas fa-bus"></i>
            <span class="logo-text">SmartBook</span>
         </div>
         <ul class="nav-links">
    <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
    <li><a href="search.php"><i class="fas fa-search"></i> ابحث عن رحلات</a></li>
    <?php if(isset($_SESSION['user_id'])): ?>
    <li><a href="my-booking.php"><i class="fas fa-ticket-alt"></i> حجوزاتي</a></li>
    <li><a href="profile.php"><i class="fas fa-user"></i> حسابي</a></li>
    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
    <?php else: ?>
    <li><a href="login.php" class="active"><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</a></li>
    <?php endif; ?>
</ul>
        </nav>
    </header>
    <!-- رسائل الخطأ والنجاح -->
    <?php if (!empty($error)): ?>
        <div class="message error" style="max-width: 1000px; margin: 20px auto; padding: 15px; background: #fee; color:#c33; border-radius: 8px; text-align: center;">
        <?php echo $error; ?>
    </div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="message success" style="max-width: 1000px; margin: 20px auto; padding: 15px; background: #efffef; color:#2a7; border-radius: 8px; text-align: center;">
        <?php echo $success; ?>
    </div>
    <?php endif; ?>
    <!--صفحة تسجيل  -->
    <main class="login-page">
    <div class="container">
        <div class="login-container">
         <!-- قسم تسجيل الدخول -->
         <section class="login-section">
            <h2>مرحباً بعودتك</h2>
            <p class="login-subtitle">تسجيل الدخول الى حسابك</p>
            <form class="login-form" method="POST">
                <div class="input-group">
                    <label for="email">البريدالإلكتروني</label>
                    <input type="email" id="email" name="email" placeholder="ادخل بريدك الالكتروني" required>
                </div>
                <div class="input-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password" placeholder="ادخل كلمة المرور" required>
                </div>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox">تذكرني
                    </label>
                    <a href="#" class="forgot-password">هل نسيت كلمة المرور</a>
                </div>
                <button type="submit" name="login" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>تسجيل الدخول
                </button>
            </form>
            <div class="social-login">
                <p>تسجيل الدخول بواسطة</p>
                <div class="social-buttons">
                    <button type="button" class="social-btn google-btn">
                        <i class="fab fa-google">جوجل</i>
                    </button>
                    <button type="button" class="social-btn facebook-btn">
                        <i class="fab fa-facebook">فيسبوك</i>
                    </button>
                </div>
            </div>
         </section>
         <!-- قسم انشاء حساب جديد -->
         <section class="signup-section">
            <h2> انشاء حساب جديد </h2>
           <p class="signuo-subtitle">انشئ حساباً للبدء</p>
           <form class="signup-form" method="POST">
            <div class="input-row">
                <div class="input-group">
                    <label for="firstName">الاسم الاول</label>
                    <input type="text" id="firstName" name="first_name" placeholder="الاسم الاول" required>
                </div>
                <div class="input-group">
                    <label for="lastName">الاسم الاخير</label>
                    <input type="text" id="lastName" name="last_name" placeholder="الاسم الاخير" required>
                </div>
            </div>
            <div class="input-group">
                <label for="signupEmail">البريدالإلكتروني</label>
                <input type="email" id="signupEmail" name="signup_email" placeholder="ادخل بريدك الإلكتروني" required>
            </div>
            <div class="input-group">
                <label for="signupPassword"> كلمة المرور</label>
                <input type="password" id="signupPassword" name="signup_password" placeholder="أنشئ كلمة مرور" required>
            </div>
            <div class="input-group">
                <label for="confirmPassword">تأكيد كلمة المرور</label>
                <input type="password" id="confirmPassword" name="confirm_password" placeholder="أعد إدخال كلمة المرور" required>
            </div>
               <label class="terms-agreement">
                <input type="checkbox" required>اوافق على 
                <a href="#">شروط الخدمة </a> و
                <a href="#">سياسة الخصوصية</a>
               </label>
               <button type="submit" name="register" class="signup-btn">
                <i class="fas fa-user-plus"></i>إنشاء حساب
               </button>
           </form>
         </section>
        </div>
    </div>
</main>
</body>
</html>