<?php
// Create database and tables
$conn = new mysqli("localhost", "root", "");

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS research_journal");
$conn->select_db("research_journal");

// Users table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100),
    password VARCHAR(100),
    name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Researches table
$conn->query("CREATE TABLE IF NOT EXISTS researches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    field VARCHAR(100),
    summary TEXT,
    cover_image VARCHAR(500),
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Researchers table
$conn->query("CREATE TABLE IF NOT EXISTS researchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    research_id INT,
    name VARCHAR(100),
    email VARCHAR(100)
)");

// Add test users
$conn->query("INSERT IGNORE INTO users (email, password, name) VALUES 
    ('admin@example.com', 'password123', 'المشرف')");

// Get admin user ID
$result = $conn->query("SELECT id FROM users WHERE email = 'admin@example.com'");
$admin = $result->fetch_assoc();
$admin_id = $admin['id'];

// 10 Default Researches
$default_researches = [
    [
        'title' => 'تطوير نظام ذكي للكشف عن الأمراض النباتية',
        'field' => 'ذكاء صناعي',
        'summary' => 'بحث في تطوير نظام ذكي للكشف المبكر عن الأمراض النباتية باستخدام تقنيات معالجة الصور والذكاء الاصطناعي. يهدف النظام إلى مساعدة المزارعين في الكشف المبكر عن الأمراض وحماية المحاصيل.',
        'cover_image' => 'https://images.unsplash.com/photo-1559131397-f94da358d3cb?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. أحمد محمد', 'email' => 'ahmed@example.com'],
            ['name' => 'م. سارة عبدالله', 'email' => 'sara@example.com'],
            ['name' => 'د. خالد حسن', 'email' => 'khaled@example.com']
        ]
    ],
    [
        'title' => 'أمن الشبكات اللاسلكية في المؤسسات التعليمية',
        'field' => 'أمن سيبراني',
        'summary' => 'دراسة تحليلية لأمن الشبكات اللاسلكية في المؤسسات التعليمية وطرق تحسين الحماية. البحث يقدم حلولاً عملية لتأمين الشبكات ضد الهجمات الإلكترونية.',
        'cover_image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. محمد علي', 'email' => 'mohamed@example.com'],
            ['name' => 'أ. فاطمة أحمد', 'email' => 'fatima@example.com']
        ]
    ],
    [
        'title' => 'تطبيق جوال لتعليم البرمجة للمبتدئين',
        'field' => 'برمجة',
        'summary' => 'تصميم وتطوير تطبيق جوال تفاعلي لتعليم أساسيات البرمجة باستخدام لغات بسيطة. التطبيق مناسب للمبتدئين ويتضمن تمارين تفاعلية.',
        'cover_image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. عمر خالد', 'email' => 'omar@example.com'],
            ['name' => 'م. نورا سعيد', 'email' => 'noura@example.com']
        ]
    ],
    [
        'title' => 'تحليل البيانات الضخمة في القطاع الصحي',
        'field' => 'علوم البيانات',
        'summary' => 'استخدام تقنيات تحليل البيانات الضخمة لتحسين خدمات القطاع الصحي. البحث يركز على تحليل بيانات المرضى وتحسين التشخيص الطبي.',
        'cover_image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. نورة عبدالرحمن', 'email' => 'nouraa@example.com'],
            ['name' => 'د. وليد مصطفى', 'email' => 'waleed@example.com']
        ]
    ],
    [
        'title' => 'نظام حماية متقدم لتطبيقات الويب',
        'field' => 'أمن سيبراني',
        'summary' => 'تطوير نظام حماية متقدم لاكتشاف ومنع الهجمات الإلكترونية على تطبيقات الويب. النظام يستخدم تقنيات التعلم الآلي لاكتشاف الأنماط الضارة.',
        'cover_image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. سامي راشد', 'email' => 'sami@example.com'],
            ['name' => 'م. لينا كمال', 'email' => 'lina@example.com']
        ]
    ],
    [
        'title' => 'تحسين جودة الاتصالات في المناطق النائية',
        'field' => 'اتصالات',
        'summary' => 'دراسة لتحسين جودة ومدى الاتصالات اللاسلكية في المناطق النائية والريفية. البحث يقدم حلولاً مبتكرة لتحسين تغطية الشبكة.',
        'cover_image' => 'https://images.unsplash.com/photo-1546054450-61a3eff2b50f?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. حسين علي', 'email' => 'hussain@example.com'],
            ['name' => 'أ. مريم عبدالله', 'email' => 'mariam@example.com']
        ]
    ],
    [
        'title' => 'روبوت ذكي لمساعدة كبار السن',
        'field' => 'ذكاء صناعي',
        'summary' => 'تصميم روبوت ذكي يستخدم تقنيات الذكاء الاصطناعي لمساعدة كبار السن في المنزل. الروبوت قادر على تقديم المساعدة في المهام اليومية.',
        'cover_image' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. علي محمد', 'email' => 'ali@example.com'],
            ['name' => 'د. منى حسن', 'email' => 'mona@example.com']
        ]
    ],
    [
        'title' => 'نظام إدارة ذكي للطاقة',
        'field' => 'شبكات',
        'summary' => 'تطوير نظام ذكي لإدارة استهلاك الطاقة في المباني باستخدام إنترنت الأشياء. النظام يهدف إلى تقليل استهلاك الطاقة وتكاليف التشغيل.',
        'cover_image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. فهد سليمان', 'email' => 'fahad@example.com'],
            ['name' => 'أ. ناصر راشد', 'email' => 'nasser@example.com']
        ]
    ],
    [
        'title' => 'منصة تعليمية للذكاء الاصطناعي',
        'field' => 'برمجة',
        'summary' => 'إنشاء منصة تعليمية تفاعلية لتعليم مفاهيم الذكاء الاصطناعي وتعلم الآلة. المنصة تناسب الطلاب والمهتمين بالتكنولوجيا.',
        'cover_image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. عبدالله محمد', 'email' => 'abdullah@example.com'],
            ['name' => 'م. سلوى علي', 'email' => 'salwa@example.com']
        ]
    ],
    [
        'title' => 'تحليل حركة المرور باستخدام الذكاء الاصطناعي',
        'field' => 'علوم البيانات',
        'summary' => 'استخدام تقنيات الذكاء الاصطناعي لتحليل أنماط حركة المرور وتحسين التنقل في المدن. البحث يساهم في حل مشكلة الازدحام المروري.',
        'cover_image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=800&auto=format&fit=crop',
        'user_id' => $admin_id,
        'researchers' => [
            ['name' => 'د. ناصر الخالدي', 'email' => 'naser@example.com'],
            ['name' => 'د. هدى محمد', 'email' => 'huda@example.com']
        ]
    ]
];

// Insert default researches
foreach ($default_researches as $research) {
    // Check if research already exists
    $check = $conn->query("SELECT id FROM researches WHERE title = '{$research['title']}'");
    
    if ($check->num_rows == 0) {
        // Insert research
        $conn->query("INSERT INTO researches (title, field, summary, cover_image, user_id) VALUES (
            '{$research['title']}', 
            '{$research['field']}', 
            '{$research['summary']}', 
            '{$research['cover_image']}', 
            {$research['user_id']}
        )");
        
        $research_id = $conn->insert_id;
        
        // Insert researchers
        foreach ($research['researchers'] as $researcher) {
            $conn->query("INSERT INTO researchers (research_id, name, email) VALUES (
                $research_id, 
                '{$researcher['name']}', 
                '{$researcher['email']}'
            )");
        }
    }
}

echo "<div style='text-align: center; padding: 50px; font-family: Arial;'>
        <h2 style='color: #28a745;'>✅ تم إنشاء قاعدة البيانات بنجاح!</h2>
        <p>تم إنشاء 10 أبحاث افتراضية مع صور وباحثين</p>
        <a href='index.php' style='background: #1ba4cd; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; display: inline-block; margin-top: 20px;'>
            الدخول إلى النظام
        </a>
        <p style='margin-top: 30px; color: #666;'>
            يمكنك تسجيل الدخول باستخدام:<br>
            البريد: admin@example.com<br>
            كلمة المرور: password123
        </p>
      </div>";
?>