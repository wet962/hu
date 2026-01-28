<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php"); 
    exit;
}

require 'config/db.php'; 

if(isset($_POST['add_custom_page'])){
    $title = $_POST['title'];
    $content = $_POST['content'] ?? '';
    $btn_color = $_POST['btn_color'];
    $img = null;
    if(!empty($_FILES['image']['name'])){
        $img = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/images/'.$img);
    }
    $stmt = $conn->prepare("INSERT INTO custom_pages (title, content, image, button_color) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $title, $content, $img, $btn_color);
    $stmt->execute();
    header("Location: admin-panel.php"); exit;
}

if(isset($_POST['add_post_to_page'])){
    $page_id = $_POST['page_id'];
    $post_text = $_POST['post_text'] ?? '';
    $img = null;
    if(!empty($_FILES['post_image']['name'])){
        $img = time().'_'.$_FILES['post_image']['name'];
        move_uploaded_file($_FILES['post_image']['tmp_name'], 'uploads/images/'.$img);
    }
    $stmt = $conn->prepare("INSERT INTO custom_posts (page_id, post_text, post_image) VALUES (?,?,?)");
    $stmt->bind_param("iss", $page_id, $post_text, $img);
    $stmt->execute();
    header("Location: admin-panel.php"); exit;
}

if(isset($_POST['add_category'])){
    $name = $_POST['name'];
    $img = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/images/'.$img);
    $stmt = $conn->prepare("INSERT INTO categories (name,image) VALUES (?,?)");
    $stmt->bind_param("ss",$name,$img);
    $stmt->execute();
    header("Location: admin-panel.php"); exit;
}

if(isset($_POST['add_material'])){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $img = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/images/'.$img);
    $stmt = $conn->prepare("INSERT INTO materials (title,category_id,image) VALUES (?,?,?)");
    $stmt->bind_param("sis",$title,$category_id,$img);
    $stmt->execute();
    header("Location: admin-panel.php"); exit;
}

if(isset($_POST['add_pdf'])){
    $material_id = $_POST['material_id'];
    $title = $_POST['title'];
    $file = time().'_'.$_FILES['pdf']['name'];
    move_uploaded_file($_FILES['pdf']['tmp_name'], 'uploads/pdf/'.$file);
    $stmt = $conn->prepare("INSERT INTO pdfs (material_id,title,file) VALUES (?,?,?)");
    $stmt->bind_param("iss",$material_id,$title,$file);
    $stmt->execute();
    header("Location: admin-panel.php"); exit;
}

if(isset($_POST['delete_item'])){
    $id = $_POST['id'];
    $table = $_POST['table'];
    $stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    header("Location: admin-panel.php"); exit;
}

$categories_res = $conn->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $categories_res->fetch_all(MYSQLI_ASSOC);

$materials_res = $conn->query("SELECT m.*, c.name as cat_name FROM materials m JOIN categories c ON m.category_id=c.id ORDER BY m.id DESC");
$materials = $materials_res->fetch_all(MYSQLI_ASSOC);

$custom_pages_res = $conn->query("SELECT * FROM custom_pages ORDER BY id DESC");
$custom_pages = $custom_pages_res->fetch_all(MYSQLI_ASSOC);

$pdfs_res = $conn->query("SELECT p.*, m.title AS mat_title FROM pdfs p JOIN materials m ON p.material_id=m.id ORDER BY p.id DESC LIMIT 10");
$pdfs = $pdfs_res->fetch_all(MYSQLI_ASSOC);

$posts_res = $conn->query("SELECT cp.*, p.title as page_title FROM custom_posts cp JOIN custom_pages p ON cp.page_id = p.id ORDER BY cp.id DESC LIMIT 10");
$posts = $posts_res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإدارة الشاملة | مكتبة وطن</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f0f7f4; font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; padding-bottom: 50px; }
        header { background: #15803d; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .container { padding: 20px; max-width: 1200px; margin: auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 20px; }
        section { background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #15803d; }
        h2 { color: #15803d; font-size: 1.2rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; margin-top: 5px; }
        .btn-add { background: #22c55e; color: white; }
        .btn-post { background: #f59e0b; color: white; }
        .btn-del { background: #ef4444; color: white; padding: 5px 10px; font-size: 0.8rem; width: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; margin-top: 10px; }
        th, td { padding: 10px; text-align: center; border-bottom: 1px solid #eee; }
        .scroll-box { max-height: 200px; overflow-y: auto; border: 1px solid #eee; margin-top: 10px; border-radius: 8px; }
        @media (max-width: 600px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<header>
    <h3><i class="fas fa-tools"></i> لوحة التحكم </h3>
    <a href="logout.php" style="color: white; text-decoration: none; font-weight: bold;"><i class="fas fa-sign-out-alt"></i> خروج</a>
</header>

<div class="container">

    <section>
        <h2><i class="fas fa-th-large"></i> 1. إنشاء الأزرار الجديدة</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="اسم الزر" required>
            <label>لون الزر:</label>
            <input type="color" name="btn_color" value="#22c55e">
            <textarea name="content" placeholder="وصف الزر"></textarea>
            <input type="file" name="image">
            <button name="add_custom_page" class="btn btn-add">إنشاء الزر</button>
        </form>
        <div class="scroll-box">
            <table>
                <?php foreach($custom_pages as $cp): ?>
                <tr>
                    <td><?= $cp['title'] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $cp['id'] ?>">
                            <input type="hidden" name="table" value="custom_pages">
                            <button name="delete_item" class="btn-del">حذف</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

    <section style="border-top-color: #f59e0b;">
        <h2><i class="fas fa-paper-plane"></i> 2. النشر داخل زر معين</h2>
        <form method="post" enctype="multipart/form-data">
            <select name="page_id" required>
                <option value="">-- اختر الزر المستهدف --</option>
                <?php foreach($custom_pages as $cp): ?>
                <option value="<?= $cp['id'] ?>"><?= $cp['title'] ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="post_text" placeholder="اكتب نص المنشور..."></textarea>
            <input type="file" name="post_image">
            <button name="add_post_to_page" class="btn btn-post">نشر الآن</button>
        </form>
        <div class="scroll-box">
            <table>
                <?php foreach($posts as $p): ?>
                <tr>
                    <td><?= $p['page_title'] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="table" value="custom_posts">
                            <button name="delete_item" class="btn-del">حذف</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

    <section>
        <h2><i class="fas fa-folder"></i> 3. إدارة الأقسام </h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="اسم القسم" required>
            <input type="file" name="image" required>
            <button name="add_category" class="btn btn-add">إضافة القسم</button>
        </form>
        <div class="scroll-box">
            <table>
                <?php foreach($categories as $c): ?>
                <tr>
                    <td><?= $c['name'] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="table" value="categories">
                            <button name="delete_item" class="btn-del">حذف</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

    <section>
        <h2><i class="fas fa-book"></i> 4. إدارة المواد</h2>
        <form method="post" enctype="multipart/form-data">
            <select name="category_id" required>
                <option value="">اختر القسم التابع له</option>
                <?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>"><?= $c['name'] ?></option><?php endforeach; ?>
            </select>
            <input type="text" name="title" placeholder="اسم المادة" required>
            <input type="file" name="image" required>
            <button name="add_material" class="btn btn-add">إضافة المادة</button>
        </form>
        <div class="scroll-box">
            <table>
                <?php foreach($materials as $m): ?>
                <tr>
                    <td><?= $m['title'] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <input type="hidden" name="table" value="materials">
                            <button name="delete_item" class="btn-del">حذف</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

    <section>
        <h2><i class="fas fa-file-pdf"></i> 5. إدارة ملفات PDF</h2>
        <form method="post" enctype="multipart/form-data">
            <select name="material_id" required>
                <option value="">اختر المادة</option>
                <?php foreach($materials as $m): ?><option value="<?= $m['id'] ?>"><?= $m['title'] ?> (<?= $m['cat_name'] ?>)</option><?php endforeach; ?>
            </select>
            <input type="text" name="title" placeholder="عنوان الملف " required>
            <input type="file" name="pdf" required>
            <button name="add_pdf" class="btn btn-add">رفع الملف</button>
        </form>
        <div class="scroll-box">
            <table>
                <?php foreach($pdfs as $f): ?>
                <tr>
                    <td><?= $f['title'] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $f['id'] ?>">
                            <input type="hidden" name="table" value="pdfs">
                            <button name="delete_item" class="btn-del">حذف</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

</div>

</body>
</html>
