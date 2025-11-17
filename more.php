<?php
require_once 'auth/session_handler.php';
$isLoggedIn = isLoggedIn();
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض الصور - مدينة جبلة التاريخية</title>
    <link rel="stylesheet" href="css/more.css">
    <link rel="stylesheet" href="css/footer.css">
    <style>
        .back-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background: linear-gradient(135deg, #8b4513 0%, #6b4423 100%);
            color: #f4e4bc;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: background 0.3s ease;
            width: fit-content;
            text-align: center;
        }

        .back-button:hover {
            background: linear-gradient(135deg, #6b4423 0%, #5c4033 100%);
        }

        @media (max-width: 768px) {
            .back-button {
                padding: 8px 15px;
                font-size: 0.95em;
            }
        }

        @media (max-width: 480px) {
            .back-button {
                padding: 8px 12px;
                font-size: 0.9em;
            }
        }
    </style>
</head>

<body>
    <div class="gallery-container">
        <h1>معرض الصور التاريخية</h1>
        <?php if ($isLoggedIn): ?>
            <?php $user = getCurrentUser(); ?>
            <div style="text-align: center; margin-bottom: 20px; padding: 10px; background: #f4e4bc; border-radius: 5px;">
                <span style="color: #8b4513; font-weight: bold;">مرحباً <?php echo htmlspecialchars($user['username']); ?></span>
                <?php if (isAdmin()): ?>
                    <a href="admin/dashboard.php" style="margin-right: 20px; background: #28a745; color: white; padding: 5px 15px; border-radius: 5px; text-decoration: none; display: inline-block;">لوحة التحكم</a>
                <?php endif; ?>
                <a href="auth/logout.php" style="margin-right: 20px; background: #d9534f; color: white; padding: 5px 15px; border-radius: 5px; text-decoration: none; display: inline-block;">تسجيل الخروج</a>
            </div>
        <?php endif; ?>

        <!-- الصور العلوية -->
        <div class="gallery-grid">
            <a href="<?php echo $isLoggedIn ? 'Inscriptions/home.php' : 'auth/login.php?redirect=Inscriptions/home.php'; ?>" class="image-card">
                <img src="img/imgmore/1.jpg" alt="صورة 1">
                <div class="image-description">
                    <h3>نقوش قديمة</h3>
                    <p>نافذة زجاجية ملونة بنقوش هندسية وزخارف نباتية. الألوان الزاهية مثل الأحمر والأخضر والأزرق والأصفر تتداخل بشكل جميل لتشكل تصاميم معقدة وجذابة، مما يضفي جمالاً وروعة على المكان.</p>
                </div>
            </a>
            <a href="<?php echo $isLoggedIn ? 'Clothes/home/home.php' : 'auth/login.php?redirect=Clothes/home/home.php'; ?>" class="image-card">
                <img src="img/imgmore/2.jpg" alt="صورة 2">
                <div class="image-description">
                    <h3>ملابس تقليدية</h3>


                    <p>ملابس تقليدية، ويغطى الراس بشال مزخرف بألوان نابضة بالحياة. الشال يظهر تفاصيل دقيقة وزخارف معقدة، مما يضفي لمسة جمالية على الزي البسيط. الشال يعكس التراث والثقافة المحلية بوضوح.</p>
                </div>
            </a>
        </div>

        <!-- الصورة المركزية -->
        <a href="<?php echo $isLoggedIn ? 'arms/home/home.php' : 'auth/login.php?redirect=arms/home/home.php'; ?>" class="center-image image-card">
            <img src="img/imgmore/3.jpg" alt="الصورة المركزية">
            <div class="image-description">
                <h3>اسلحة قديمة</h3>
                <p>بندقية قديمة ذات ماسورة قصيرة، مصنوعة من الخشب والمعدن. يتميز السلاح بتفاصيل زخرفية على المقبض وأجزاء معدنية ذهبية اللون، ويعرض على حامل خشبي.</p>
            </div>
        </a>

        <!-- الصور السفلية -->
        <div class="gallery-grid">
            <a href="<?php echo $isLoggedIn ? 'house/home/home.php' : 'auth/login.php?redirect=house/home/home.php'; ?>" class="image-card">
                <img src="img/imgmore/4.jpeg" alt="صورة 4">
                <div class="image-description">
                    <h3>المباني الاثرية</h3>
                    <p>الجامع الكبير بجبله</p>
                </div>
            </a>
            <a href="<?php echo $isLoggedIn ? 'Currencies/home/home.php' : 'auth/login.php?redirect=Currencies/home/home.php'; ?>" class="image-card">
                <img src="img/imgmore/5.jpg" alt="صورة 5">
                <div class="image-description">
                    <h3>العملات القديمة</h3>
                    <p>العملات القديمة التي تم استخراجها من المناطق التاريخية</p>
                </div>
            </a>
        </div>
    </div>
    <a href="index.php" class="back-button">رجوع إلى الصفحة الرئيسية</a>

    <?php include 'includes/footer.php'; ?>
</body>

</html>