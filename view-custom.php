<?php
require 'config/db.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

// جلب بيانات الزر
$stmt = $conn->prepare("SELECT * FROM custom_pages WHERE id = ?");
$stmt->execute([$_GET['id']]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$page) {
    echo "القسم غير موجود";
    exit;
}


$posts_stmt = $conn->prepare("SELECT * FROM custom_posts WHERE page_id = ? ORDER BY id DESC");
$posts_stmt->execute([$_GET['id']]);
$posts = $posts_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page['title']) ?> | مكتبة وطن</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --main-color: <?= $page['button_color'] ?>; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        
        body { background: #f0f2f5; color: #1c1e21; line-height: 1.6; }

        
        header {
            background: var(--main-color);
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        header h1 { font-size: clamp(1rem, 4vw, 1.5rem); }

        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: bold;
            transition: 0.3s;
        }

        
        .container {
            width: 95%;
            max-width: 800px;
            margin: 20px auto;
        }

       
        .post-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #ddd;
        }

        .post-text {
            font-size: 1.1rem;
            margin-bottom: 15px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .post-img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            display: block;
            object-fit: contain;
            max-height: 70vh; 
        }

        
        @media (max-width: 600px) {
            header { padding: 12px 3%; }
            .post-card { padding: 15px; border-radius: 0; margin-left: -2.5%; width: 105%; } 
            .post-text { font-size: 1rem; }
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #888;
        }
    </style>
</head>
<body>

<header>
    <h1><?= htmlspecialchars($page['title']) ?></h1>
    <a href="index.php" class="btn-back"><i class="fas fa-arrow-right"></i> رجوع</a>
</header>

<div class="container">
    
    <?php if(!empty($page['content']) || !empty($page['image'])): ?>
    <div class="post-card" style="border-top: 5px solid var(--main-color);">
        <?php if($page['content']): ?>
            <div class="post-text"><strong>حول القسم:</strong><br><?= htmlspecialchars($page['content']) ?></div>
        <?php endif; ?>
        <?php if($page['image']): ?>
            <img src="uploads/images/<?= $page['image'] ?>" class="post-img">
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ccc;">

    <?php if(count($posts) > 0): ?>
        <?php foreach($posts as $post): ?>
            <div class="post-card">
                <?php if(!empty($post['post_text'])): ?>
                    <div class="post-text"><?= htmlspecialchars($post['post_text']) ?></div>
                <?php endif; ?>

                <?php if(!empty($post['post_image'])): ?>
                    <img src="uploads/images/<?= htmlspecialchars($post['post_image']) ?>" class="post-img" loading="lazy">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php elseif(empty($page['content']) && empty($page['image'])): ?>
        <div class="empty-state">
            <i class="fas fa-box-open fa-3x"></i>
            <p style="margin-top:10px;">لا يوجد محتوى مضاف حالياً في هذا القسم.</p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>