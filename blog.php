<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> سید عسگر موسوی وکیل پایه یک</title>
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/style.css">
</head>


<?php include 'php/header.php'; ?>
<section class="hero container">

    <h1>مقالات حقوقی</h1>
    <p>آخرین مقالات و ویدئوهای آموزشی حقوق خانواده</p>
</section>

<section class="container" style="display:flex; gap:30px; flex-wrap:wrap; padding-top:40px;">

    <!-- لیست مقالات -->
    <div class="articles-list" style="flex:3; display:grid; grid-template-columns:1fr 1fr; gap:30px;">
        <?php
        $articles = [
            ['title'=>'نمونه مقاله اول','category'=>'حقوق خانواده','summary'=>'خلاصه‌ای از مقاله اول.','image'=>'images/article1.jpg','link'=>'single-article.php'],
            ['title'=>'نمونه مقاله دوم','category'=>'قراردادها','summary'=>'خلاصه‌ای از مقاله دوم.','image'=>'images/article2.jpg','link'=>'single-article.php'],
            ['title'=>'نمونه مقاله سوم','category'=>'وکیل آنلاین','summary'=>'خلاصه‌ای از مقاله سوم.','image'=>'images/article3.jpg','link'=>'single-article.php'],
            ['title'=>'نمونه مقاله چهارم','category'=>'مهریه','summary'=>'خلاصه‌ای از مقاله چهارم.','image'=>'images/article4.jpg','link'=>'single-article.php']
        ];

        foreach($articles as $article){
            echo '<div class="card article-card">';
            echo '<img src="'.$article['image'].'" alt="'.$article['title'].'">';
            echo '<div class="article-info" style="padding:15px;">';
            echo '<span class="article-category" style="background:var(--brand-secondary); color:var(--color-white); padding:4px 10px; border-radius:8px; font-size:13px;">'.$article['category'].'</span>';
            echo '<h2 style="margin:10px 0;">'.$article['title'].'</h2>';
            echo '<p>'.$article['summary'].'</p>';
            echo '<a href="'.$article['link'].'" class="btn btn-primary">مطالعه بیشتر</a>';
            echo '</div></div>';
        }
        ?>
    </div>

    <!-- سایدبار -->
    <aside class="sidebar" style="flex:1; display:flex; flex-direction:column; gap:20px;">
        <div class="widget" style="background:var(--color-white); padding:20px; border-radius:var(--border-radius); box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            <h3 style="color:var(--brand-secondary);">مقالات پربازدید</h3>
            <ul>
                <li><a href="#">نمونه قرارداد ازدواج</a></li>
                <li><a href="#">چگونه دادخواست طلاق تنظیم کنیم</a></li>
                <li><a href="#">نکات حقوقی مهریه</a></li>
            </ul>
        </div>
        <div class="widget" style="background:var(--color-white); padding:20px; border-radius:var(--border-radius); box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            <h3 style="color:var(--brand-secondary);">کتاب‌ها و PDFها</h3>
            <ul>
                <li><a href="#">نمونه قرارداد اجاره</a></li>
                <li><a href="#">نمونه دادخواست حضانت</a></li>
                <li><a href="#">کتاب قوانین خانواده</a></li>
            </ul>
        </div>
        <div class="widget" style="background:var(--color-white); padding:20px; border-radius:var(--border-radius); box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            <h3 style="color:var(--brand-secondary);">داستان‌های حقوقی</h3>
            <ul>
                <li><a href="#">پرونده حضانت موفق</a></li>
                <li><a href="#">موفقیت در قراردادها</a></li>
            </ul>
        </div>
    </aside>

</section>

<!-- صفحه‌بندی -->
<section class="pagination container" style="text-align:center; padding:30px 0;">
    <a href="#" class="btn btn-primary" style="margin:0 5px;">قبلی</a>
    <a href="#" class="btn btn-primary" style="margin:0 5px;">1</a>
    <a href="#" class="btn btn-primary" style="margin:0 5px;">2</a>
    <a href="#" class="btn btn-primary" style="margin:0 5px;">3</a>
    <a href="#" class="btn btn-primary" style="margin:0 5px;">بعدی</a>
</section>

<?php include 'php/footer.php'; ?>

<script src="js/script.js"></script>
</html>
