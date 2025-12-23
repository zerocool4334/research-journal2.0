<?php
require 'config.php';
checkLogin();

// Get all researches with author name
$result = $conn->query("
    SELECT researches.*, users.name as author_name
    FROM researches 
    JOIN users ON researches.user_id = users.id 
    ORDER BY researches.created_at DESC
");
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عرض الأبحاث - المجلة الإلكترونية</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            background: #f8f9fa; 
        }
        
        .navbar { 
            background: linear-gradient(135deg, #1ba4cd 0%, #2d8bc0 100%); 
            color: white; 
            padding: 15px 30px; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        .navbar a { 
            color: white; 
            margin: 0 10px; 
            text-decoration: none; 
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .container { 
            max-width: 1200px; 
            margin: auto; 
            padding: 30px 20px; 
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .page-header h1 {
            color: #1ba4cd;
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .page-header p {
            color: #666;
            font-size: 18px;
        }
        
        .search-container {
            position: relative;
            margin-bottom: 30px;
            max-width: 600px;
            margin: 0 auto 40px;
        }
        
        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-size: 16px;
            transition: all 0.3s;
            box-sizing: border-box;
        }
        
        .search-input:focus {
            border-color: #1ba4cd;
            outline: none;
            box-shadow: 0 0 0 3px rgba(27, 164, 205, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }
        
        .research-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .research-card { 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.08); 
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .research-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .research-image { 
            width: 100%; 
            height: 200px; 
            object-fit: cover; 
        }
        
        .research-content { 
            padding: 25px; 
        }
        
        .research-title { 
            color: #333;
            margin: 0 0 10px 0;
            font-size: 20px;
            line-height: 1.4;
        }
        
        .field-badge { 
            background: #e3f2fd; 
            color: #1ba4cd;
            padding: 6px 15px; 
            border-radius: 20px; 
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .research-summary { 
            color: #666; 
            line-height: 1.6; 
            margin-bottom: 20px;
            font-size: 15px;
        }
        
        .researchers-container {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .researchers-title {
            color: #1ba4cd;
            margin: 0 0 10px 0;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .researcher-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .researcher-tag {
            background: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
            color: #555;
            border: 1px solid #e0e0e0;
        }
        
        .meta-info { 
            color: #888; 
            font-size: 14px; 
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .author {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .date {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            grid-column: 1 / -1;
        }
        
        .empty-state i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
            display: block;
        }
        
        .add-research-btn {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .research-grid {
                grid-template-columns: 1fr;
            }
            
            .search-input {
                padding: 12px 45px 12px 15px;
            }
            
            .research-content {
                padding: 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <div class="navbar">
        <div style="font-size: 22px; font-weight: bold;">
            <i class="fas fa-book"></i> المجلة الإلكترونية
        </div>
        <div>
            <a href="home.php"><i class="fas fa-home"></i> الرئيسية</a>
            <a href="add.php"><i class="fas fa-plus-circle"></i> إضافة بحث</a>
            <a href="view.php" style="background: rgba(255,255,255,0.2);"><i class="fas fa-eye"></i> عرض الأبحاث</a>
            <a href="my.php"><i class="fas fa-list"></i> أبحاثي</a>
            <a href="logout.php" style="background: rgba(220, 53, 69, 0.8);"><i class="fas fa-sign-out-alt"></i> خروج</a>
        </div>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-search"></i> استعراض الأبحاث</h1>
            <p>تصفح أحدث الأبحاث العلمية المنشورة في المجلة</p>
        </div>
        
        <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="ابحث عن بحث بالعنوان، المجال، أو المحتوى..." id="searchInput">
        </div>
        
        <div class="research-grid" id="researchList">
            <?php if ($result->num_rows === 0): ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h3>لا توجد أبحاث منشورة بعد</h3>
                    <p>كن أول من ينشر بحثه العلمي في المجلة</p>
                    <a href="add.php" class="add-research-btn">
                        <i class="fas fa-plus"></i> إضافة بحث جديد
                    </a>
                </div>
            <?php else: ?>
                <?php while($research = $result->fetch_assoc()): 
                    // Get researchers for this research
                    $res_result = $conn->query("SELECT name FROM researchers WHERE research_id = {$research['id']}");
                    $researchers_count = $res_result->num_rows;
                ?>
                <div class="research-card" 
                     data-title="<?php echo htmlspecialchars($research['title']); ?>" 
                     data-field="<?php echo htmlspecialchars($research['field']); ?>"
                     data-summary="<?php echo htmlspecialchars($research['summary']); ?>">
                    
                    <!-- Research Image -->
                    <?php if(!empty($research['cover_image'])): ?>
                        <img src="<?php echo $research['cover_image']; ?>" 
                             alt="<?php echo $research['title']; ?>" 
                             class="research-image"
                             onerror="this.src='https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&auto=format&fit=crop'">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&auto=format&fit=crop" 
                             alt="صورة البحث" 
                             class="research-image">
                    <?php endif; ?>
                    
                    <!-- Research Content -->
                    <div class="research-content">
                        <h3 class="research-title"><?php echo $research['title']; ?></h3>
                        <span class="field-badge"><?php echo $research['field']; ?></span>
                        
                        <p class="research-summary"><?php echo substr($research['summary'], 0, 150) . '...'; ?></p>
                        
                        <!-- Researchers Section -->
                        <?php if($researchers_count > 0): ?>
                        <div class="researchers-container">
                            <h4 class="researchers-title">
                                <i class="fas fa-users"></i>
                                فريق البحث (<?php echo $researchers_count; ?> باحث)
                            </h4>
                            <div class="researcher-list">
                                <?php 
                                $count = 0;
                                while($researcher = $res_result->fetch_assoc()): 
                                    if ($count < 3): // Show first 3 researchers
                                ?>
                                    <span class="researcher-tag"><?php echo $researcher['name']; ?></span>
                                <?php 
                                    endif;
                                    $count++;
                                endwhile; 
                                
                                if ($researchers_count > 3): ?>
                                    <span class="researcher-tag">+<?php echo $researchers_count - 3; ?> آخرون</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="meta-info">
                            <div class="author">
                                <i class="fas fa-user-circle"></i>
                                <span><?php echo $research['author_name']; ?></span>
                            </div>
                            <div class="date">
                                <i class="far fa-calendar-alt"></i>
                                <span><?php echo date('Y-m-d', strtotime($research['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.research-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const title = card.dataset.title.toLowerCase();
                const field = card.dataset.field.toLowerCase();
                const summary = card.dataset.summary.toLowerCase();
                
                // Show card if search term matches any field
                if (title.includes(searchTerm) || field.includes(searchTerm) || summary.includes(searchTerm)) {
                    card.style.display = 'block';
                    visibleCount++;
                    
                    // Add highlight animation
                    card.style.animation = 'none';
                    setTimeout(() => {
                        card.style.animation = 'fadeIn 0.5s ease';
                    }, 10);
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show message if no results
            const emptyState = document.querySelector('.empty-state');
            if (emptyState) {
                if (visibleCount === 0 && searchTerm !== '') {
                    if (!document.getElementById('noResults')) {
                        const noResults = document.createElement('div');
                        noResults.id = 'noResults';
                        noResults.className = 'empty-state';
                        noResults.innerHTML = `
                            <i class="fas fa-search"></i>
                            <h3>لا توجد نتائج</h3>
                            <p>لم يتم العثور على أبحاث تطابق "${searchTerm}"</p>
                            <button onclick="clearSearch()" style="background: #1ba4cd; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 10px;">
                                عرض جميع الأبحاث
                            </button>
                        `;
                        document.getElementById('researchList').appendChild(noResults);
                    }
                } else {
                    const noResults = document.getElementById('noResults');
                    if (noResults) noResults.remove();
                }
            }
        });
        
        function clearSearch() {
            document.getElementById('searchInput').value = '';
            document.getElementById('searchInput').dispatchEvent(new Event('input'));
            document.getElementById('searchInput').focus();
        }
        
        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .research-card {
                animation: fadeIn 0.5s ease;
            }
        `;
        document.head.appendChild(style);
        
        // Add loading effect to images
        document.querySelectorAll('.research-image').forEach(img => {
            img.style.opacity = '0';
            img.style.transition = 'opacity 0.3s';
            
            img.onload = function() {
                this.style.opacity = '1';
            };
            
            // If image fails to load, show placeholder
            img.onerror = function() {
                this.src = 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&auto=format&fit=crop';
                this.style.opacity = '1';
            };
        });
    </script>
</body>
</html>