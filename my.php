<?php
require 'config.php';
checkLogin();

$user_id = $_SESSION['user_id'];

// Get my researches
$result = $conn->query("SELECT * FROM researches WHERE user_id = $user_id ORDER BY created_at DESC");

// Delete research
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM researches WHERE id = $id AND user_id = $user_id");
    header('Location: my.php');
    exit();
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أبحاثي</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .navbar { background: #1ba4cd; color: white; padding: 15px; }
        .navbar a { color: white; margin: 0 10px; text-decoration: none; }
        .container { max-width: 1000px; margin: auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #f8f9fa; padding: 15px; text-align: right; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: top; }
        .actions a { margin: 0 5px; text-decoration: none; }
        .edit { color: #ffc107; }
        .delete { color: #dc3545; }
        .add-btn { background: #28a745; color: white; padding: 10px 20px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .thumbnail { width: 60px; height: 40px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div class="navbar">
        <a href="home.php">🏠 الرئيسية</a>
        <a href="add.php">➕ إضافة بحث</a>
        <a href="view.php">👁️ عرض الأبحاث</a>
        <a href="my.php">📝 أبحاثي</a>
        <a href="logout.php" style="float: left;">🚪 خروج</a>
    </div>
    
    <div class="container">
        <h2>أبحاثي</h2>
        
        <a href="add.php" class="add-btn">➕ إضافة بحث جديد</a>
        
        <table>
            <tr>
                <th>الصورة</th>
                <th>العنوان</th>
                <th>المجال</th>
                <th>التاريخ</th>
                <th>الإجراءات</th>
            </tr>
            
            <?php while($research = $result->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if(!empty($research['cover_image'])): ?>
                        <img src="<?php echo $research['cover_image']; ?>" 
                             class="thumbnail" 
                             alt="<?php echo $research['title']; ?>"
                             onerror="this.src='https://via.placeholder.com/60x40/1ba4cd/ffffff?text=Cover'">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/60x40/1ba4cd/ffffff?text=No+Image" 
                             class="thumbnail" 
                             alt="لا توجد صورة">
                    <?php endif; ?>
                </td>
                <td><?php echo $research['title']; ?></td>
                <td><?php echo $research['field']; ?></td>
                <td><?php echo $research['created_at']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $research['id']; ?>" class="edit">✏️ تعديل</a>
                    <a href="?delete=<?php echo $research['id']; ?>" class="delete" 
                       onclick="return confirm('هل تريد حذف البحث: <?php echo addslashes($research['title']); ?>؟')">🗑️ حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>