<?php
session_start();
require 'config/db.php';


if(!isset($_SESSION['admin'])){
    header("Location: admin.php");
    exit;
}

if(isset($_POST['add_category'])){
    $name = $_POST['name'];
    $img = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/images/'.$img);
    $conn->prepare("INSERT INTO categories (name,image) VALUES (?,?)")->execute([$name,$img]);
}

if(isset($_POST['edit_category'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    if($_FILES['image']['name']){
        $img = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/images/'.$img);
        $conn->prepare("UPDATE categories SET name=?, image=? WHERE id=?")->execute([$name,$img,$id]);
    } else {
        $conn->prepare("UPDATE categories SET name=? WHERE id=?")->execute([$name,$id]);
    }
}

if(isset($_POST['delete_category'])){
    $id = $_POST['id'];
    $conn->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
}

if(isset($_POST['add_material'])){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $img = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/images/'.$img);
    $conn->prepare("INSERT INTO materials (title,category_id,image) VALUES (?,?,?)")->execute([$title,$category_id,$img]);
}

if(isset($_POST['delete_material'])){
    $id = $_POST['id'];
    $conn->prepare("DELETE FROM materials WHERE id=?")->execute([$id]);
}

if(isset($_POST['add_pdf'])){
    $material_id = $_POST['material_id'];
    $title = $_POST['title'];
    $file = time().'_'.$_FILES['pdf']['name'];
    move_uploaded_file($_FILES['pdf']['tmp_name'], 'uploads/pdf/'.$file);
    $conn->prepare("INSERT INTO pdfs (material_id,title,file) VALUES (?,?,?)")->execute([$material_id,$title,$file]);
}

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$materials = $conn->query("SELECT * FROM materials ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$pdfs = $conn->query("SELECT p.*, m.title AS material_name, m.category_id, c.name AS category_name 
                      FROM pdfs p 
                      JOIN materials m ON p.material_id=m.id 
                      JOIN categories c ON m.category_id=c.id
                      ORDER BY p.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
<style>
body{background:#f0f4f8;font-family:Poppins;margin:0;padding:0;}
section{background:#fff;margin:20px;padding:20px;border-radius:15px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
input,select,button{width:100%;padding:10px;margin:5px 0;border-radius:8px;border:1px solid #ccc;}
button{background:#2563eb;color:#fff;border:none;cursor:pointer;}
img{width:100%;height:150px;object-fit:cover;border-radius:10px;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{border:1px solid #ddd;padding:8px;text-align:center;}
th{background:#1e3a8a;color:white;}
</style>
</head>
<body>

<h1 style="text-align:center;margin:20px;">لوحة التحكم</h1>

<section>


<section>
<h2>إحصائيات الزيارات</h2>
<table>
<tr><th>النوع</th><th>الاسم</th><th>عدد الزيارات</th></tr>
<?php
$stats = $conn->query("SELECT s.*, c.name AS category_name, m.title AS material_name 
                       FROM stats s
                       LEFT JOIN categories c ON s.type='category' AND s.ref_id=c.id
                       LEFT JOIN materials m ON s.type='material' AND s.ref_id=m.id
                       ORDER BY s.visits DESC")->fetchAll(PDO::FETCH_ASSOC);

foreach($stats as $st){
    $name = $st['type']=='category' ? $st['category_name'] : $st['material_name'];
    echo "<tr><td>{$st['type']}</td><td>{$name}</td><td>{$st['visits']}</td></tr>";
}
?>
</table>
</section>

<h2>الأقسام</h2>
<form method="post" enctype="multipart/form-data">
<input type="text" name="name" placeholder="اسم القسم" required>
<input type="file" name="image" required>
<button name="add_category">إضافة قسم</button>
</form>

<table>
<tr><th>ID</th><th>الاسم</th><th>الصورة</th><th>تعديل</th><th>حذف</th></tr>
<?php foreach($categories as $c): ?>
<tr>
<td><?= $c['id'] ?></td>
<td><?= $c['name'] ?></td>
<td><img src="uploads/images/<?= $c['image'] ?>" alt="<?= $c['name'] ?>"></td>
<td>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $c['id'] ?>">
<input type="text" name="name" value="<?= $c['name'] ?>" required>
<input type="file" name="image">
<button name="edit_category">تعديل</button>
</form>
</td>
<td>
<form method="post">
<input type="hidden" name="id" value="<?= $c['id'] ?>">
<button name="delete_category">حذف</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
</section>

<section>
<h2>المواد</h2>
<form method="post" enctype="multipart/form-data">
<select name="category_id" required>
<option value="">اختر القسم</option>
<?php foreach($categories as $c): ?>
<option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
<?php endforeach; ?>
</select>
<input type="text" name="title" placeholder="اسم المادة" required>
<input type="file" name="image" required>
<button name="add_material">إضافة مادة</button>
</form>

<table>
<tr><th>ID</th><th>القسم</th><th>اسم المادة</th><th>صورة</th><th>حذف</th></tr>
<?php foreach($materials as $m): ?>
<tr>
<td><?= $m['id'] ?></td>
<td>
<?php
$cat_name = '';
foreach($categories as $c){ 
    if($c['id'] == $m['category_id']){ $cat_name = $c['name']; break; }
}
echo $cat_name;
?>
</td>
<td><?= $m['title'] ?></td>
<td><img src="uploads/images/<?= $m['image'] ?>" alt="<?= $m['title'] ?>"></td>
<td>
<form method="post">
<input type="hidden" name="id" value="<?= $m['id'] ?>">
<button name="delete_material">حذف</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
</section>

<section>
<h2>التلخيصات PDF</h2>
<form method="post" enctype="multipart/form-data">
<select name="category_id" id="categorySelect" required>
<option value="">اختر القسم</option>
<?php foreach($categories as $c): ?>
<option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
<?php endforeach; ?>
</select>

<select name="material_id" id="materialSelect" required>
<option value="">اختر المادة</option>
</select>

<input type="text" name="title" placeholder="عنوان التلخيص" required>
<input type="file" name="pdf" accept="application/pdf" required>
<button name="add_pdf">رفع التلخيص</button>
</form>

<table>
<tr><th>ID</th><th>القسم & المادة</th><th>عنوان التلخيص</th><th>PDF</th></tr>
<?php foreach($pdfs as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['category_name'].' > '.$p['material_name'] ?></td>
<td><?= $p['title'] ?></td>
<td><a href="uploads/pdf/<?= $p['file'] ?>" target="_blank">عرض</a></td>
</tr>
<?php endforeach; ?>
</table>
</section>

<script>
const categories = <?php echo json_encode($categories); ?>;
const materials = <?php echo json_encode($materials); ?>;
const categorySelect = document.getElementById('categorySelect');
const materialSelect = document.getElementById('materialSelect');

categorySelect.addEventListener('change', ()=>{
    const catId = categorySelect.value;
    materialSelect.innerHTML = '<option value="">اختر المادة</option>';
    materials.forEach(m=>{
        if(m.category_id == catId){
            const opt = document.createElement('option');
            opt.value = m.id;
            opt.textContent = m.title;
            materialSelect.appendChild(opt);
        }
    });
});
</script>

</body>
</html>
