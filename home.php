<?php
require 'config.php';
checkLogin();

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Get my research count
$result = $conn->query("SELECT COUNT(*) as count FROM researches WHERE user_id = $user_id");
$research_count = $result->fetch_assoc()['count'];

// Get 3 latest researches for featured section
$featured_researches = $conn->query("
    SELECT researches.*, users.name as author_name,
    (SELECT GROUP_CONCAT(name SEPARATOR ', ') FROM researchers WHERE research_id = researches.id) as researchers
    FROM researches 
    JOIN users ON researches.user_id = users.id 
    ORDER BY researches.created_at DESC 
    LIMIT 3
");
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .navbar { background: #1ba4cd; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .nav-links a { color: white; margin: 0 10px; text-decoration: none; }
        .container { padding: 20px; }
        .welcome { background: #e3f2fd; padding: 20px; border-radius: 10px; margin-bottom: 30px; }
        .actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .action-card { background: white; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-decoration: none; color: #333; }
        .action-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .action-icon { font-size: 40px; margin-bottom: 10px; }
        .featured { margin-top: 30px; }
        .featured-title { color: #1ba4cd; margin-bottom: 20px; }
        .research-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .research-item { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .research-img { width: 100%; height: 150px; object-fit: cover; }
        .research-content { padding: 15px; }
        .research-field { background: #e3f2fd; padding: 3px 10px; border-radius: 3px; font-size: 12px; }
        .researchers { font-size: 12px; color: #666; margin-top: 5px; }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <div style="font-size: 20px; font-weight: bold;">
            📚 المجلة الإلكترونية
        </div>
        <div class="nav-links">
            <a href="home.php">🏠 الرئيسية</a>
            <a href="add.php">➕ إضافة بحث</a>
            <a href="view.php">👁️ عرض الأبحاث</a>
            <a href="my.php">📝 أبحاثي</a>
            <a href="about.php">ℹ️ من نحن</a>
            <a href="logout.php">🚪 خروج</a>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome">
            <h1>مرحباً <?php echo $username; ?>!</h1>
            <p>أنت الآن في لوحة تحكم المجلة الإلكترونية - منصة نشر الأبحاث العلمية</p>
        </div>
        
        <div class="actions">
            <a href="add.php" class="action-card">
                <div class="action-icon" style="color: #28a745;">➕</div>
                <h3>إضافة بحث جديد</h3>
                <p>أضف بحثك العلمي</p>
            </a>
            
            <a href="view.php" class="action-card">
                <div class="action-icon" style="color: #17a2b8;">👁️</div>
                <h3>استعراض الأبحاث</h3>
                <p>شاهد جميع الأبحاث</p>
            </a>
            
            <a href="my.php" class="action-card">
                <div class="action-icon" style="color: #ffc107;">📝</div>
                <h3>أبحاثي</h3>
                <p>عدد أبحاثك: <?php echo $research_count; ?></p>
            </a>
            
            <a href="about.php" class="action-card">
                <div class="action-icon" style="color: #6f42c1;">ℹ️</div>
                <h3>عن المجلة</h3>
                <p>تعرف على المزيد</p>
            </a>
        </div>
        
        <!-- Featured Researches Section -->
        <div class="featured">
            <h2 class="featured-title">أحدث الأبحاث المنشورة</h2>
            <div class="research-grid">
                <?php while($research = $featured_researches->fetch_assoc()): ?>
                <div class="research-item">
                    <img src="<?php echo $research['cover_image'] ?: 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&auto=format&fit=crop'; ?>" 
                         alt="<?php echo $research['title']; ?>" 
                         class="research-img">
                    <div class="research-content">
                        <h4><?php echo substr($research['title'], 0, 50) . '...'; ?></h4>
                        <span class="research-field"><?php echo $research['field']; ?></span>
                        <p style="font-size: 13px; margin: 10px 0;"><?php echo substr($research['summary'], 0, 80) . '...'; ?></p>
                        
                        <?php if(!empty($research['researchers'])): ?>
                        <div class="researchers">
                            <strong>الباحثون:</strong> <?php echo $research['researchers']; ?>
                        </div>
                        <?php endif; ?>
                        
                        <div style="font-size: 11px; color: #999; margin-top: 10px;">
                            بواسطة: <?php echo $research['author_name']; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <a href="view.php" style="background: #1ba4cd; color: white; padding: 10px 30px; text-decoration: none; border-radius: 5px;">
                    عرض جميع الأبحاث
                </a>
            </div>
        </div>
    </div>
</body>
</html>