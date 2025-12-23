<?php
require 'config.php';

// If already logged in, go to home
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit();
}

$error = '';

// Handle login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['name'];
        header('Location: home.php');
    } else {
        $error = "خطأ في البريد أو كلمة المرور";
    }
}

// Handle registration
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Check if email exists
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    
    if ($check->num_rows > 0) {
        $error = "البريد مسجل مسبقاً";
    } else {
        $conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
        $success = "تم التسجيل بنجاح! يمكنك تسجيل الدخول الآن.";
    }
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول / التسجيل</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 0; }
        .container { max-width: 400px; margin: 50px auto; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .tabs { display: flex; margin-bottom: 20px; }
        .tab { flex: 1; text-align: center; padding: 10px; cursor: pointer; background: #eee; }
        .tab.active { background: #1ba4cd; color: white; }
        .form { display: none; }
        .form.active { display: block; }
        input { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background: #1ba4cd; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
        .error { color: red; background: #fee; padding: 10px; }
        .success { color: green; background: #efe; padding: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="tabs">
            <div class="tab active" onclick="showTab('login')">تسجيل الدخول</div>
            <div class="tab" onclick="showTab('register')">إنشاء حساب</div>
        </div>
        
        <div class="form-box">
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" class="form active" id="loginForm">
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
                <input type="password" name="password" placeholder="كلمة المرور" required>
                <button name="login">تسجيل الدخول</button>
            </form>
            
            <!-- Register Form -->
            <form method="POST" class="form" id="registerForm">
                <input type="text" name="name" placeholder="الاسم الكامل" required>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
                <input type="password" name="password" placeholder="كلمة المرور" required>
                <button name="register">إنشاء حساب</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                بيانات اختبار:<br>
                admin@example.com / password123
            </p>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            // Update tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Show form
            document.querySelectorAll('.form').forEach(form => {
                form.classList.remove('active');
            });
            document.getElementById(tabName + 'Form').classList.add('active');
        }
    </script>
</body>
</html>