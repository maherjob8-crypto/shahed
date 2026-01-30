<?php
session_start();
//الاتصال بالقاعدة
include 'config/database.php';
// //جلب الرحلات
 $featured_trip_query = "SELECT * FROM trips WHERE seats_available > 0 ORDER BY departure_time ASC LIMIT 6";
$featured_trip_result = mysqli_query($conn, $featured_trip_query);
// //التحقق من وجود نتائج
 $has_trips = ($featured_trip_result && mysqli_num_rows($featured_trip_result) > 0);
// //حالة المستخدم
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartBook -حجز تذاكر الباصات الذكي</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- font awesom -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cario:wght@300;400;600;700&display=swap">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav container">
            <div class="logo">
           <i class="fas fa-bus"></i>
          <span class="logo-text">SmartBook</span>
            </div>
            <ul class="nav-links">
    <li><a href="index.php" class="active"><i class="fas fa-home"></i> الرئيسية</a></li>
    <li><a href="search.php"><i class="fas fa-search"></i> ابحث عن رحلات</a></li>
    <li><a href="my-booking.php"><i class="fas fa-ticket-alt"></i> حجوزاتي</a></li>
    <li><a href="profile.php"><i class="fas fa-user"></i> حسابي</a></li>
    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
</ul>
        </nav>
    </header>
    <!-- Hero section -->
    <section class="hero">
        <div class="container">
          <div class="hero-content">
        <h1 class="hero-title">
         <i class="fas fa-brain"></i>احجز رحلتك بسهولة
        </h1>
        <p class="hero-subtitle">
         حجز الباصات الذكية
        </p>
        <!-- search Box -->
        <div class="search-box">
          <form class="search-form" action="search.php" method="GET">
            <div class="form-row">
                <div class="input-group">
                  <label><i class="fas fa-map-marker-alt"></i>من</label>
              <input type="text" name="form" placeholder="المدينة الحالية">
                </div>
              <div class="input-group">
               <label><i class="fas fa-flag"></i>الى</label>
               <input type="text" name="to" placeholder="المدينة الهدف">
              </div>
            </div>
             <div class="form-row">
            <div class="input-group">
                <label><i class="fas fa-calendar"></i> تاريخ المغادرة</label>
                 <input type="date" name="date">
            </div>
            <div class="input-group">
              <label><i class="fas fa-users"></i> المسافرون</label>
              <select name="travelers">
                <option value="1">1 المسافر</option>
                <option value="2">2 المسافر</option>
                <option value="3">3 المسافر</option>
                <option value="4">المسافر 4</option>
                <option value="5">المسافر 5</option>
              </select>
            </div>
             </div>
             <button type="submit" class="search-btn" name="search">
                <i class="fas fa-search"></i> ابحث
             </button>
          </form>
        </div>
        </div>
        </div>
    </section>
    <!-- Features -->
    <section class="features">
      <div class="container">
        <h2>لماذا تختار -  SmartBook?</h2>
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-brain"></i>
            </div>
            <h3>توصيل ذكي</h3>
            <p>خوازميات ذكية تجد لك أفضل مسار حسب تفضيلاتك</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-bolt"></i>
            </div>
            <h3>تأكيد فوري</h3>
            <p>احصل على تذاكر مؤكدة مع تحديثات التوافر المباشرة</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>أمن ومضمون</h3>
            <p>بياناتك الشخصية محمية بنسبة %100</p>
          </div>
        </div>
      </div>
    </section>
 <!-- شات بوت SmartBook  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div id="chatbot-container">
    <!-- زر فتح الشات -->
    <button id="chatbot-toggle" title="افتح المساعد">
        <i class="fas fa-robot"></i>
    </button>
    
    <!-- نافذة المحادثة -->
    <div id="chatbot-window">
        <!-- الهيدر -->
        <div class="chatbot-header">
            <div class="header-content">
                <i class="fas fa-robot"></i>
                <strong>مساعد SmartBook</strong>
                <span class="chatbot-status"></span>
            </div>
            <button id="chatbot-close">×</button>
        </div>
        
        <!-- جسم المحادثة -->
        <div class="chatbot-body" id="chatbot-messages">
            <!-- الرسائل تظهر هنا -->
        </div>
        
        <!-- الفوتر -->
        <div class="chatbot-footer">
            <div class="chat-input">
                <input type="text" id="chatbot-input" placeholder="اسأل عن الرحلات، الحجز، الأسعار" autocomplete="off">
                <button id="chatbot-send" title="إرسال">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
            
            <!-- أزرار سريعة -->
            <div class="quick-buttons">
                <button class="quick-btn">البحث عن رحلات</button>
                <button class="quick-btn">صفحة الحجوزات</button>
                <button class="quick-btn">الأسعار</button>
                <button class="quick-btn">مساعدة</button>
            </div>
        </div>
    </div>
</div>

<!-- ربط JavaScript -->
<script src="chat.js"></script>
</body>
</html>
<?php
//اغلاق الاتصال
if (isset($conn)) {
  mysqli_close($conn);
}
?>