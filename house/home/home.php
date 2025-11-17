<?php
require_once '../../auth/session_handler.php';
requireLogin('../../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
require_once '../../includes/gallery_items.php';
$user = getCurrentUser();
$dynamicHouses = getGalleryItems('houses');
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض الصور - مدينة جبلة التاريخية</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="../../css/footer.css">
</head>

<body>
    <h1>معرض الصور التاريخية - مرحباً <?php echo htmlspecialchars($user['username']); ?></h1>
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="../../auth/logout.php" style="background: #d9534f; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;">تسجيل الخروج</a>
    </div>
    <div class="gallery-container">
        <!-- صف يحتوي على صورة ونص -->
        <div class="image-text-row">
            <div class="image-container">
                <img src="img/1.jpeg" alt="صورة 1">
            </div>
            <div class="text-container">
                <p>الجامع الكبير في جبله :يتكون من منارتين وفيه درجة الالف بنيت من الف حجر فيه اربعه وثلاثون دعامه تقيم المسجد وفيه التاج فوق الجامع تمثيل لتاج الملكه اروئ وعمر المناره الحمراء 350 او اكثر سنه تحيط به مجموعه من الغرف لحلقات القران الكريم وهذه الغرف استخدمها الطلاب الذين ياتون من كل محافظات اليمن ومن الخارج وتم بناء الجامع في عهد الملكه اروى بنت احمد الصليحي.</p>
            </div>
        </div>

        <!-- صف يحتوي على صورة ونص -->
        <div class="image-text-row">
            <div class="image-container">
                <img src="img/2.jpeg" alt="صورة 2">
            </div>
            <div class="text-container">
                <p>جسر الصفاء الاخضر: هو بناء قديم يربط بين جبلين ويستخدم للعبور عليه لااجتياز الماء الجاري وعمره 300 عام وتم بنائه في عصر الملكه اروى بنت احمد الصليحي</p>
            </div>
        </div>

        <!-- صف يحتوي على صورة ونص -->
        <div class="image-text-row">
            <div class="image-container">
                <img src="img/3.jpeg" alt="صورة 3">
            </div>
            <div class="text-container">
                <p>جسر الخشبه : هو اشهر جسر يربط بين المدينه وسوق الخشبه وهو ممر رئيسي كانت جبله تربط ب 5 جسور تم بنائه على يد الملكه اروى بنت احمد الصليحي.</p>
            </div>
        </div>

        <!-- صف يحتوي على صورة ونص -->
        <div class="image-text-row">
            <div class="image-container">
                <img src="img/4.jpeg" alt="صورة 4">
            </div>
            <div class="text-container">
                <p>جسر الساقيه("عباره عن ممر للمياه الاتيه من جبل التعكر الى جميع المنازل في حبله والملكه اروى مدت العديد من السواقي ومن اشهرها مد الساقيه من جبل التعكر الى جامع الجند في تعز واخرى من جبل التعكر الى الجامع الكبير في جبله").</p>
            </div>
        </div>

        <!-- صف يحتوي على صورة ونص -->
        <div class="image-text-row">
            <div class="image-container">
                <img src="img/5.jpeg" alt="صورة 5">
            </div>
            <div class="text-container">
                <p>هذا ماتبقى من قصر الملكه اروى كان القصر يحيط به نهران عن اليمين والشمال بناه الفلكيون على اتجاه الشمس بحيث تشرق الشمس لكل غرف ويتكون من 360 غرفه للملكه فقط على عدد ايام السنه وباقيه القصر لللخدم.</p>
            </div>
        </div>

        <!-- صف يحتوي على صورة ونص -->
        <div class="image-text-row">
            <div class="image-container">
                <img src="img/6.jpeg" alt="صورة 6">
            </div>
            <div class="text-container">
                <p>هذا مسجد قبة الشيخ يعقوب عمر المناره 400 سنه منقوش في جدران القبه سورة الرحمن كامله واسماء الله الحسنى كامله .</p>
            </div>
        </div>
    </div>

    <?php if (!empty($dynamicHouses)) : ?>
        <section class="dynamic-buildings">
            <h2>إضافات الإدارة</h2>
            <p>مبانٍ ومواقع أثرية تمت إضافتها حديثاً.</p>
            <?php foreach ($dynamicHouses as $item) : ?>
                <div class="image-text-row dynamic-row">
                    <div class="image-container">
                        <img src="<?php echo htmlspecialchars('../../' . $item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    </div>
                    <div class="text-container">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 30px;">
        <a href="../../more.php" style="background: #8b4513; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;">رجوع إلى الصفحة السابقة</a>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>

</html>