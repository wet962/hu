<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>مكتبة وطن الاقتصاد</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

*{margin:0;padding:0;box-sizing:border-box;font-family:'Cairo', sans-serif;}


body{
    background: #ffffff; 
    color:#333;
    min-height: 100vh;
}

header{
    background: #15803d; 
    color:white;
    padding:20px 25px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

header h1{font-size:2em;font-weight:700;}


.about-team{
    width:92%;
    max-width:850px;
    margin:50px auto;
    padding:40px 30px;
    background:#111827; 
    color:#ffffff; 
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0, 0, 0, 0.2);
    line-height:1.8;
    text-align:center;
}


.about-team h3{
    margin-bottom:25px;
    font-size:2.2em;
    color: #3b82f6; 
    font-weight: 700;
}

.about-team p {
    font-size: 1.1rem;
    color: #e5e7eb; 
}


.categories-button{
    display:inline-block;
    margin-top:35px;
    padding:12px 40px;
    background:#15803d;
    color:white;
    border:none;
    border-radius:12px;
    font-size:1.15em;
    cursor:pointer;
    transition:0.3s ease;
    text-decoration:none;
    font-weight: bold;
    box-shadow: 0 4px 15px rgba(21, 128, 61, 0.3);
}

.categories-button:hover{
    background:#16a34a;
    transform:translateY(-3px);
    box-shadow: 0 6px 20px rgba(21, 128, 61, 0.4);
}


.socials{margin-top:35px;display:flex;justify-content:center;gap:30px;}
.socials a{color:#ffffff;font-size:2rem;text-decoration:none;transition:0.3s;}
.socials a:hover{color:#3b82f6;transform:scale(1.2);}


@media(max-width:768px){
    .about-team{margin:30px 15px; padding:30px 20px;}
    header h1 { font-size: 1.5em; }
    .about-team h3 { font-size: 1.8em; }
}
</style>
</head>
<body>

<header>
    <h1>مكتبة وطن الاقتصاد</h1>
</header>

<div class="container">
    <div class="about-team">
        <h3>فريق وطن الاقتصاد</h3>
        <p>
        سلامٌ عليكم…<br>
        لسنا اسمًا عابرًا ولا مبادرةً مؤقتة، بل رؤيةٌ تؤمن بأن الطالب لا يسير وحده، وأن المعرفة حين تُشارك تُثمر وتصنع الفرق.<br><br>
        نقف إرشادًا وعونًا لطلبة كليتنا، نُسهّل الطريق، ونُجيب التساؤلات، وندعم المسيرة الأكاديمية بثقة ووضوح.<br><br>
        يقدّم فريق وطن الاقتصاد دعمًا علميًا متكاملًا يشمل شرح المواد، التلاخيص، الكتب، الامتحانات التجريبية، وTest Banks، لتكون المعلومة في متناول الجميع، إيمانًا بأن التميّز حقٌّ لكل مجتهد.<br><br>
        هذه المكتبة وُجدت لخدمتكم وتسهيل رحلتكم الأكاديمية، ونسأل الله أن نكون عند حسن ظنكم، ولا نرجو إلا دعوةً صادقة 🤍<br><br>
        <strong>#فريق_وطن_الاقتصاد</strong><br>
        <strong>#أنتم_الوطن_وأنتم_أهله</strong>
        </p>

        <a href="categories.php" class="categories-button">انتقل إلى الأقسام</a>

        <div class="socials">
            <a href="https://www.instagram.com/watan_hu?igsh=OHFpdDJwN2MxbzZo" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.facebook.com/share/185Lb1kukh/?mibextid=wwXIfr" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="https://youtube.com/@watan_economic-?si=52gjWRcEU8dXaj1T" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
</div>

</body>
</html>