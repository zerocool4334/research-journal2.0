<?php
require 'config.php';
checkLogin();
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>من نحن</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .navbar { background: #1ba4cd; color: white; padding: 15px; }
        .navbar a { color: white; margin: 0 10px; text-decoration: none; }
        .container { max-width: 800px; margin: auto; padding: 20px; }
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
        .feature { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div class="navbar">
        <a href="home.php">🏠 الرئيسية</a>
        <a href="add.php">➕ إضافة بحث</a>
        <a href="view.php">👁️ عرض الأبحاث</a>
        <a href="my.php">📝 أبحاثي</a>
        <a href="about.php">ℹ️ من نحن</a>
        <a href="logout.php" style="float: left;">🚪 خروج</a>
    </div>
    
    <div class="container">
        <h1>من نحن</h1>
        <p>المجلة الإلكترونية للبحوث العلمية - منصة رائدة لنشر الأبحاث في المجالات التقنية والعلمية.</p>
        
        <div class="features">
            <div class="feature">
                <h3>📚 نشر علمي</h3>
                <p>نظام مراجعة علمية دقيق لضمان جودة الأبحاث المنشورة</p>
            </div>
            <div class="feature">
                <h3>⚡ نشر سريع</h3>
                <p>وقت نشر قصير واستجابة سريعة للأبحاث المقدمة</p>
            </div>
            <div class="feature">
                <h3>🌍 وصول عالمي</h3>
                <p>إتاحة الأبحاث للباحثين حول العالم</p>
            </div>
        </div>
        
        <h3>مجالات البحث:</h3>
        <ul>
            <li>برمجة وتطوير البرمجيات</li>
            <li>شبكات الحاسوب</li>
            <li>اتصالات البيانات</li>
            <li>ذكاء اصطناعي</li>
            <li>أمن سيبراني</li>
        </ul>
    </div>
</body>
</html>