<?php
session_start();


if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: admin-panel.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $password = $_POST['password'];

    
    if ($password === 'admin123@') {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php"); 
        exit;
    } else {
        $error = "كلمة السر غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول الإدارة</title>
    <style>
        body {
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }
        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #1e3a8a; }
        .error { color: #dc2626; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>دخول الإدارة</h2>
    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="post">
        <input type="password" name="password" placeholder="أدخل كلمة السر" required>
        <button type="submit" name="login">دخول</button>
    </form>
    <br>
    <a href="index.php" style="text-decoration:none; color:#667; font-size:14px;">العودة للموقع</a>
</div>

</body>
</html>