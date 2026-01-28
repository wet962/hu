<?php
session_start();
require 'config/db.php';

$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
$categories = [];
if ($result) {
    $categories = $result->fetch_all(MYSQLI_ASSOC);
}

$cp_stmt = $conn->query("SELECT * FROM custom_pages ORDER BY id ASC");
$custom_pages = [];
if ($cp_stmt) {
    while($cp = $cp_stmt->fetch_assoc()) {
        $custom_pages[] = $cp;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأقسام | مكتبة وطن الاقتصاد</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Cairo', sans-serif;}
        
        body{background:#064e3b; color:#ffffff; overflow-x: hidden;}

        header{
            background: #065f46;
            color:white;
            padding:15px 5%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 4px 20px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1{font-size: clamp(1.1em, 4vw, 1.6em); font-weight:700; display: flex; align-items: center; gap: 10px; cursor: pointer;}

        .nav-buttons { display:flex; gap:10px; align-items: center; flex-wrap: wrap;}
        .nav-buttons a {
            text-decoration:none;
            padding:10px 18px;
            border-radius:12px;
            font-weight:600;
            font-size: 0.9rem;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
        }

        .btn-home { background: #10b981; }
        .btn-home:hover { background: #059669; transform: translateY(-2px); }

        .btn-custom { border: 1px solid rgba(255,255,255,0.3); }
        .btn-custom:hover { transform: translateY(-2px); filter: brightness(1.2); }

        .btn-admin { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); }
        .btn-admin:hover { background: white; color: #064e3b; }

        .categories{
            width:90%;
            max-width:1200px;
            margin:40px auto;
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap:25px;
        }

        .category-card{
            background:#111827;
            border-radius:18px;
            overflow:hidden;
            text-align:center;
            box-shadow:0 8px 25px rgba(0,0,0,0.4);
            transition: 0.4s;
            text-decoration: none;
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .category-card:hover{
            transform:translateY(-8px);
            box-shadow:0 15px 30px rgba(16, 185, 129, 0.25);
            border-color: #10b981;
        }

        .img-container { width: 100%; height: 180px; overflow: hidden; position: relative; border-bottom: 2px solid #065f46; }
        .category-card img{ width:100%; height:100%; object-fit:cover; transition: 0.6s; }
        .category-card:hover img { transform: scale(1.1); }

        .category-card h3{ padding:18px; font-size:1.15em; color: #ffffff; font-weight: 700; }

        .footer{
            background:#042f24;
            color:white;
            padding:40px 20px;
            text-align:center;
            margin-top:50px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-socials {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-bottom: 20px;
        }

        .footer-socials a {
            color: white;
            font-size: 1.8em;
            transition: 0.3s;
            text-decoration: none;
        }

        .footer-socials a:hover {
            color: #10b981;
            transform: translateY(-5px);
        }

        @media(max-width:768px){
            header { justify-content: center; text-align: center; }
            .nav-buttons { justify-content: center; }
        }

        @media(max-width:480px){
            .categories { width: 95%; gap: 15px; }
            .img-container { height: 150px; }
        }
    </style>
</head>

<body>

<header>
    <h1 onclick="location.href='index.php'"><i class="fas fa-layer-group"></i> الأقسام</h1>

    <div class="nav-buttons">
        <a href="index.php" class="btn-home">
            <i class="fas fa-home"></i> الرئيسية
        </a>

        <?php
        foreach($custom_pages as $cp) {
            echo '<a href="view-custom.php?id='.$cp['id'].'" class="btn-custom" 
                     style="background: '.$cp['button_color'].';">
                     '.htmlspecialchars($cp['title']).'
                  </a>';
        }
        ?>

        <a href="admin-panel.php" class="btn-admin">
            <i class="fas fa-user-shield"></i> الإدارة
        </a>
    </div>
</header>

<div class="categories">
    <?php if(count($categories) == 0): ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
            <i class="fas fa-folder-open fa-3x" style="color:rgba(255,255,255,0.3); margin-bottom: 10px;"></i>
            <p style="color:rgba(255,255,255,0.5);">لا توجد أقسام حالياً</p>
        </div>
    <?php endif; ?>

    <?php foreach($categories as $cat): ?>
        <a href="category.php?id=<?= $cat['id'] ?>" class="category-card">
            <div class="img-container">
                <img src="uploads/images/<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['name']) ?>">
            </div>
            <h3><?= htmlspecialchars($cat['name']) ?></h3>
        </a>
    <?php endforeach; ?>
</div>

<footer class="footer">
    <div class="footer-socials">
        <a href="https://www.instagram.com/watan_hu?igsh=OHFpdDJwN2MxbzZo" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.facebook.com/share/185Lb1kukh/?mibextid=wwXIfr" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="https://youtube.com/@watan_economic-?si=52gjWRcEU8dXaj1T" target="_blank"><i class="fab fa-youtube"></i></a>
    </div>
    <p>فريق وطن الاقتصاد - أنتم الوطن وأنتم أهله 🤍</p>
    <p style="opacity:0.6; font-size: 0.8em;">حقوق النشر © 2026</p>
</footer>

</body>
</html>