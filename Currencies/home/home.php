<?php
require_once '../../auth/session_handler.php';
requireLogin('../../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
require_once '../../includes/gallery_items.php';
$user = getCurrentUser();
$dynamicCurrencies = getGalleryItems('currencies');
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض الصور - مدينة جبلة التاريخية</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="../../css/footer.css">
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
    <h1>معرض الصور التاريخية - مرحباً <?php echo htmlspecialchars($user['username']); ?></h1>
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="../../auth/logout.php" style="background: #d9534f; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;">تسجيل الخروج</a>
    </div>
    <div class="gallery-container">
        <!-- العمود الأيمن -->
        <div class="gallery-column">
            <div class="image-container">
                <a href="More_information/1/1.php" class="image-link">
                    <img src="../img/1.jpg" alt="صورة 1">
                </a>
            </div>
            <div class="image-container">
                <a href="More_information/2/2.php" class="image-link">
                    <img src="../img/2.jpg" alt="صورة 2">
                </a>
            </div>
            <div class="image-container">
                <a href="More_information/3/3.php" class="image-link">
                    <img src="../img/3.jpg" alt="صورة 3">
                </a>
            </div>
            <div class="image-container">
                <a href="details4.php" class="image-link">
                    <img src="../img/4.jpg" alt="صورة 4">
                </a>
            </div>
            <div class="image-container">
                <a href="More_information/5/5.php" class="image-link">
                    <img src="../img/5.jpg" alt="صورة 5">
                </a>
            </div>
        </div>

        <!-- العمود الأيسر -->
        <div class="gallery-column">
            <div class="image-container">
                <a href="More_information/6/6.php" class="image-link">
                    <img src="../img/6.jpg" alt="صورة 6">
                </a>
            </div>
            <div class="image-container">
                <a href="More_information/7/7.php" class="image-link">
                    <img src="../img/7.jpg" alt="صورة 7">
                </a>
            </div>
            <div class="image-container">
                <a href="More_information/8/8.php" class="image-link">
                    <img src="../img/8.jpg" alt="صورة 8">
                </a>
            </div>
            <div class="image-container">
                <a href="More_information/9/9.php" class="image-link">
                    <img src="../img/9.jpg" alt="صورة 9">
                </a>
            </div>
            <div class="image-container">
                <a href="More_information/10/10.php" class="image-link">
                    <img src="../img/10.jpg" alt="صورة 10">
                </a>
            </div>
        </div>
    </div>

    <?php if (!empty($dynamicCurrencies)) : ?>
        <section class="dynamic-section">
            <h2>إضافات الإدارة</h2>
            <p>عملات قديمة تم توثيقها حديثاً من خلال لوحة التحكم.</p>
            <div class="dynamic-grid">
                <?php foreach ($dynamicCurrencies as $item) : ?>
                    <div class="image-container">
                        <a href="#" class="image-link">
                            <img src="<?php echo htmlspecialchars('../../' . $item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            <div class="image-overlay">
                                <p>
                                    <strong><?php echo htmlspecialchars($item['title']); ?></strong><br>
                                    <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                                </p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 30px;">
        <a href="../../more.php" class="back-button">رجوع إلى الصفحة السابقة</a>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>

</html>