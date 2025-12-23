<?php
require 'config.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$success = '';

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $field = $_POST['field'];
    $summary = $_POST['summary'];
    $cover_image = $_POST['cover_image']; // Image URL
    
    // Insert research with cover image
    $conn->query("INSERT INTO researches (title, field, summary, cover_image, user_id) 
                 VALUES ('$title', '$field', '$summary', '$cover_image', '$user_id')");
    $research_id = $conn->insert_id;
    
    // Add researchers (maximum 5)
    $researchers = $_POST['researcher'];
    $count = 0;
    
    foreach ($researchers as $researcher) {
        if ($count >= 5) break; // Maximum 5 researchers
        if (!empty($researcher['name']) && !empty($researcher['email'])) {
            $name = $researcher['name'];
            $email = $researcher['email'];
            $conn->query("INSERT INTO researchers (research_id, name, email) VALUES ($research_id, '$name', '$email')");
            $count++;
        }
    }
    
    $success = "تم إضافة البحث بنجاح!";
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة بحث جديد</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .navbar { background: #1ba4cd; color: white; padding: 15px; }
        .navbar a { color: white; margin: 0 10px; text-decoration: none; }
        .container { max-width: 800px; margin: auto; padding: 20px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background: #1ba4cd; color: white; border: none; padding: 10px 20px; cursor: pointer; }
        .success { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; }
        .researcher-row { display: flex; gap: 10px; margin: 10px 0; }
        .researcher-row input { flex: 1; }
        .add-researcher { background: #28a745; }
        .remove-researcher { background: #dc3545; }
        .counter { text-align: center; color: #666; margin: 10px 0; }
        .image-preview { max-width: 300px; margin: 10px 0; display: none; }
        .preview-container { text-align: center; }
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
        <h2>إضافة بحث جديد</h2>
        
        <?php if($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" id="researchForm">
            <!-- Title -->
            <input type="text" name="title" placeholder="عنوان البحث" required>
            
            <!-- Field -->
            <select name="field" required>
                <option value="">اختر مجال البحث</option>
                <option value="برمجة">برمجة</option>
                <option value="شبكات">شبكات</option>
                <option value="اتصالات">اتصالات</option>
                <option value="ذكاء صناعي">ذكاء صناعي</option>
                <option value="أمن سيبراني">أمن سيبراني</option>
            </select>
            
            <!-- Cover Image URL -->
            <input type="url" name="cover_image" id="cover_image" 
                   placeholder="رابط صورة الغلاف (https://example.com/image.jpg)"
                   oninput="previewImage()">
            
            <!-- Image Preview -->
            <div class="preview-container">
                <img id="imagePreview" class="image-preview" alt="معاينة الصورة">
                <div id="noImage" style="color: #999; font-size: 14px;">
                    سيظهر معاينة الصورة هنا عند إدخال رابط
                </div>
            </div>
            
            <!-- Summary -->
            <textarea name="summary" placeholder="ملخص البحث" rows="5" required></textarea>
            
            <!-- Researchers -->
            <h3>الباحثون (حد أقصى 5 باحثين)</h3>
            <div id="researchersContainer">
                <div class="researcher-row">
                    <input type="text" name="researcher[0][name]" placeholder="اسم الباحث" required>
                    <input type="email" name="researcher[0][email]" placeholder="بريد الباحث" required>
                    <button type="button" class="remove-researcher" disabled>✖️</button>
                </div>
            </div>
            
            <div class="counter" id="counter">الباحثون: 1/5</div>
            
            <!-- Buttons -->
            <button type="button" id="addResearcher" class="add-researcher">➕ إضافة باحث</button>
            <button type="submit" name="add" style="width: 100%; margin-top: 20px;">إرسال البحث</button>
        </form>
    </div>
    
    <script>
        let researcherCount = 1;
        const maxResearchers = 5;
        
        // Add researcher
        document.getElementById('addResearcher').addEventListener('click', function() {
            if (researcherCount >= maxResearchers) {
                alert('لا يمكن إضافة أكثر من 5 باحثين');
                return;
            }
            
            const container = document.getElementById('researchersContainer');
            const newRow = document.createElement('div');
            newRow.className = 'researcher-row';
            newRow.innerHTML = `
                <input type="text" name="researcher[${researcherCount}][name]" placeholder="اسم الباحث" required>
                <input type="email" name="researcher[${researcherCount}][email]" placeholder="بريد الباحث" required>
                <button type="button" class="remove-researcher">✖️</button>
            `;
            
            container.appendChild(newRow);
            researcherCount++;
            updateCounter();
            
            // Add remove functionality
            newRow.querySelector('.remove-researcher').addEventListener('click', function() {
                if (researcherCount > 1) {
                    newRow.remove();
                    researcherCount--;
                    updateCounter();
                }
            });
        });
        
        function updateCounter() {
            document.getElementById('counter').textContent = `الباحثون: ${researcherCount}/${maxResearchers}`;
        }
        
        // Image preview function
        function previewImage() {
            const url = document.getElementById('cover_image').value;
            const preview = document.getElementById('imagePreview');
            const noImage = document.getElementById('noImage');
            
            if (url) {
                preview.src = url;
                preview.style.display = 'block';
                noImage.style.display = 'none';
            } else {
                preview.style.display = 'none';
                noImage.style.display = 'block';
            }
        }
        
        // Validate URL on form submit
        document.getElementById('researchForm').addEventListener('submit', function(e) {
            const url = document.getElementById('cover_image').value;
            
            // Optional: If URL is provided, validate it
            if (url && !isValidUrl(url)) {
                alert('الرجاء إدخال رابط صحيح للصورة (يجب أن يبدأ بـ http:// أو https://)');
                e.preventDefault();
                return false;
            }
            
            return true;
        });
        
        function isValidUrl(string) {
            try {
                new URL(string);
                return true;
            } catch (_) {
                return false;
            }
        }
    </script>
</body>
</html>