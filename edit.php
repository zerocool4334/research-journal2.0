<?php
require 'config.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

// Get research
$result = $conn->query("SELECT * FROM researches WHERE id = $id AND user_id = $user_id");
$research = $result->fetch_assoc();

if (!$research) {
    header('Location: my.php');
    exit();
}

// Get researchers
$researchers = $conn->query("SELECT * FROM researchers WHERE research_id = $id");

// Handle update
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $field = $_POST['field'];
    $summary = $_POST['summary'];
    $cover_image = $_POST['cover_image']; // ADDED
    
    // Update research
    $conn->query("UPDATE researches SET title='$title', field='$field', summary='$summary', cover_image='$cover_image' WHERE id = $id");
    
    // Delete old researchers
    $conn->query("DELETE FROM researchers WHERE research_id = $id");
    
    // Add new researchers (maximum 5)
    $new_researchers = $_POST['researcher'];
    $count = 0;
    
    foreach ($new_researchers as $researcher) {
        if ($count >= 5) break;
        if (!empty($researcher['name']) && !empty($researcher['email'])) {
            $name = $researcher['name'];
            $email = $researcher['email'];
            $conn->query("INSERT INTO researchers (research_id, name, email) VALUES ($id, '$name', '$email')");
            $count++;
        }
    }
    
    header('Location: my.php');
    exit();
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل البحث</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .navbar { background: #1ba4cd; color: white; padding: 15px; }
        .navbar a { color: white; margin: 0 10px; text-decoration: none; }
        .container { max-width: 800px; margin: auto; padding: 20px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background: #1ba4cd; color: white; border: none; padding: 10px 20px; cursor: pointer; }
        .researcher-row { display: flex; gap: 10px; margin: 10px 0; }
        .researcher-row input { flex: 1; }
        .add-researcher { background: #28a745; }
        .remove-researcher { background: #dc3545; }
        .counter { text-align: center; color: #666; margin: 10px 0; }
        .actions { display: flex; gap: 10px; margin-top: 20px; }
        .image-preview { max-width: 300px; margin: 10px 0; }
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
        <h2>تعديل البحث</h2>
        
        <form method="POST" id="researchForm">
            <!-- Title -->
            <input type="text" name="title" value="<?php echo $research['title']; ?>" required>
            
            <!-- Field -->
            <select name="field" required>
                <option value="برمجة" <?php if($research['field']=='برمجة') echo 'selected'; ?>>برمجة</option>
                <option value="شبكات" <?php if($research['field']=='شبكات') echo 'selected'; ?>>شبكات</option>
                <option value="اتصالات" <?php if($research['field']=='اتصالات') echo 'selected'; ?>>اتصالات</option>
                <option value="ذكاء صناعي" <?php if($research['field']=='ذكاء صناعي') echo 'selected'; ?>>ذكاء صناعي</option>
            </select>
            
            <!-- Cover Image -->
            <input type="url" name="cover_image" id="cover_image" 
                   value="<?php echo $research['cover_image'] ?? ''; ?>"
                   placeholder="رابط صورة الغلاف (https://example.com/image.jpg)"
                   oninput="previewImage()">
            
            <!-- Image Preview -->
            <div class="preview-container">
                <?php if(!empty($research['cover_image'])): ?>
                    <img id="imagePreview" class="image-preview" 
                         src="<?php echo $research['cover_image']; ?>" 
                         alt="معاينة الصورة">
                <?php else: ?>
                    <img id="imagePreview" class="image-preview" style="display: none;" alt="معاينة الصورة">
                    <div id="noImage" style="color: #999; font-size: 14px;">
                        لا توجد صورة حالياً
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Summary -->
            <textarea name="summary" rows="5" required><?php echo $research['summary']; ?></textarea>
            
            <!-- Researchers -->
            <h3>الباحثون (حد أقصى 5 باحثين)</h3>
            <div id="researchersContainer">
                <?php 
                $index = 0;
                if ($researchers->num_rows > 0):
                    while($researcher = $researchers->fetch_assoc()):
                ?>
                <div class="researcher-row">
                    <input type="text" name="researcher[<?php echo $index; ?>][name]" 
                           value="<?php echo $researcher['name']; ?>" placeholder="اسم الباحث" required>
                    <input type="email" name="researcher[<?php echo $index; ?>][email]" 
                           value="<?php echo $researcher['email']; ?>" placeholder="بريد الباحث" required>
                    <button type="button" class="remove-researcher" <?php echo $index == 0 ? 'disabled' : ''; ?>>✖️</button>
                </div>
                <?php 
                    $index++;
                    endwhile;
                else:
                ?>
                <div class="researcher-row">
                    <input type="text" name="researcher[0][name]" placeholder="اسم الباحث" required>
                    <input type="email" name="researcher[0][email]" placeholder="بريد الباحث" required>
                    <button type="button" class="remove-researcher" disabled>✖️</button>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="counter" id="counter">الباحثون: <?php echo max(1, $index); ?>/5</div>
            
            <!-- Add Researcher Button -->
            <button type="button" id="addResearcher" class="add-researcher">➕ إضافة باحث</button>
            
            <!-- Action Buttons -->
            <div class="actions">
                <button type="submit" name="update">💾 حفظ التعديلات</button>
                <a href="my.php" style="color: #666; padding: 10px;">إلغاء</a>
            </div>
        </form>
    </div>
    
    <script>
        let researcherCount = <?php echo max(1, $index); ?>;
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
        
        // Add remove functionality to existing researchers
        document.querySelectorAll('.remove-researcher').forEach(btn => {
            if (!btn.disabled) {
                btn.addEventListener('click', function() {
                    if (researcherCount > 1) {
                        this.parentElement.remove();
                        researcherCount--;
                        updateCounter();
                    }
                });
            }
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
                if (noImage) noImage.style.display = 'none';
            } else {
                preview.style.display = 'none';
                if (noImage) noImage.style.display = 'block';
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
        
        // Show image preview on page load if there's an image
        window.onload = function() {
            const url = document.getElementById('cover_image').value;
            if (url) {
                previewImage();
            }
        };
    </script>
</body>
</html>