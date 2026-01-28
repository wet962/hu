<?php
session_start();
require 'config/db.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: index.php");
    exit;
}

$category_id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM categories WHERE id=?");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();
$category = $result->fetch_assoc();

if(!$category){
    echo "القسم غير موجود";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM materials WHERE category_id=? ORDER BY id DESC");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();
$materials = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($category['name']) ?> | مكتبة وطن</title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Cairo', sans-serif}
        
       
        body{background:#064e3b; color:#ffffff; line-height: 1.6; overflow-x: hidden;}

        header{
            background: #065f46;
            color:white;
            padding:15px 5%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 4px 15px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        header h1 { font-size: clamp(1rem, 4vw, 1.5rem); cursor: pointer; }

        .admin-btn{
            background: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            backdrop-filter: blur(5px);
            transition: 0.3s;
            font-size: 0.85rem;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .admin-btn:hover{ background: white; color: #064e3b; }

        .container{width:92%; max-width:1200px; margin:30px auto}

       
        .category-header{
            background: #111827;
            padding: 20px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .category-header img{
            width:clamp(60px, 15vw, 80px); 
            height:clamp(60px, 15vw, 80px);
            object-fit:cover;
            border-radius:15px;
            border: 2px solid #065f46;
        }
        .category-header h2{ font-size: clamp(1.2rem, 5vw, 1.8rem); color: #10b981; }
        .category-header p{ color: #9ca3af; }

        .materials{
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap:20px;
        }

       
        .material-card{
            background:#111827;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.5);
            transition: 0.4s;
            border: 1px solid rgba(255,255,255,0.05);
            display: flex;
            flex-direction: column;
        }
        .material-card:hover{ transform:translateY(-8px); border-color: #10b981; }

        .material-card img{ width:100%; height:180px; object-fit:cover; border-bottom: 2px solid #065f46; }

        .material-card h3{
            padding:15px 20px 10px;
            font-size: 1.2rem;
            color: #ffffff;
        }

        .pdfs{padding: 0 15px 20px; flex-grow: 1;}
        
       
        .pdfs a{
            display: flex;
            align-items: center;
            gap: 10px;
            background: #064e3b;
            color: #d1fae5;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(16, 185, 129, 0.2);
            transition: 0.3s;
            font-size: 0.9rem;
        }
        .pdfs a:hover{ background: #10b981; color: white; transform: translateX(-5px); }

        .back-btn{
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 30px;
            background: #065f46;
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .back-btn:hover { background: #10b981; }

        .footer{
            background:#042f24;
            color:white;
            padding:40px 20px;
            text-align:center;
            margin-top:60px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .footer-socials { display: flex; justify-content: center; gap: 20px; margin-bottom: 15px; }
        .footer-socials a { color: white; font-size: 1.5em; transition: 0.3s; }
        .footer-socials a:hover { color: #10b981; transform: scale(1.2); }

        @media(max-width:768px){
            .category-header { flex-direction: row; gap: 15px; padding: 15px; }
            .materials { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
        }

        @media(max-width:480px){
            header { padding: 10px 4%; }
            .category-header { flex-direction: column; text-align: center; }
            .materials { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header>
    <h1 onclick="location.href='index.php'">مكتبة وطن الاقتصاد</h1>
    <a href="login.php" class="admin-btn"><i class="fas fa-lock"></i> الإدارة</a>
</header>

<div class="container">
    <div class="category-header">
        <img src="uploads/images/<?= htmlspecialchars($category['image']) ?>">
        <div>
            <p>تصفح مواد قسم:</p>
            <h2><?= htmlspecialchars($category['name']) ?></h2>
        </div>
    </div>

    <?php if(empty($materials)): ?>
        <div style="text-align:center; padding: 50px; background: #111827; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1);">
            <i class="fas fa-box-open fa-3x" style="color: #065f46; margin-bottom: 15px;"></i>
            <p style="color: #9ca3af;">لا يوجد مواد متاحة حالياً.</p>
        </div>
    <?php else: ?>
        <div class="materials">
            <?php foreach($materials as $mat): ?>
                <div class="material-card">
                    <img src="uploads/images/<?= htmlspecialchars($mat['image']) ?>">
                    <h3><?= htmlspecialchars($mat['title']) ?></h3>
                    <div class="pdfs">
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM pdfs WHERE material_id=?");
                        $stmt->bind_param("i", $mat['id']);
                        $stmt->execute();
                        $pdf_result = $stmt->get_result();
                        $pdfs = $pdf_result->fetch_all(MYSQLI_ASSOC);

                        if($pdfs):
                            foreach($pdfs as $pdf):
                        ?>
                            <a href="uploads/pdf/<?= htmlspecialchars($pdf['file']) ?>" target="_blank">
                                <i class="fas fa-file-pdf" style="color: #f87171;"></i>
                                <?= htmlspecialchars($pdf['title']) ?>
                            </a>
                        <?php endforeach; else: ?>
                            <p style="text-align:center; color:#6b7280; font-size: 0.85em; padding: 10px;">قريباً الملفات...</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <a href="categories.php" class="back-btn">
        <i class="fas fa-arrow-right"></i> العودة للأقسام
    </a>
</div>

<footer class="footer">
    <div class="footer-socials">
        <a href="https://www.instagram.com/watan_hu?igsh=OHFpdDJwN2MxbzZo" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.facebook.com/share/185Lb1kukh/?mibextid=wwXIfr" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="https://youtube.com/@watan_economic-?si=52gjWRcEU8dXaj1T" target="_blank"><i class="fab fa-youtube"></i></a>
    </div>
    <p>فريق وطن الاقتصاد - معكم في كل خطوة 🤍</p>
</footer>

</body>
</html>