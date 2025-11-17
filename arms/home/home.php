<?php
require_once '../../auth/session_handler.php';
requireLogin('../../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
require_once '../../includes/gallery_items.php';
$user = getCurrentUser();
$dynamicItems = getGalleryItems('arms');
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض الأسلحة اليمنية - مدينة جبلة التاريخية</title>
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
    <h1>معرض الأسلحة اليمنية التاريخية - مرحباً <?php echo htmlspecialchars($user['username']); ?></h1>
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="../../auth/logout.php" style="background: #d9534f; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;">تسجيل الخروج</a>
    </div>

    <div class="gallery-container">
        <div class="gallery-column">
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/1.jpg" alt="جنابي 1">
                    <div class="image-overlay">
                        <p>جنبية صينية مجنحة مطعّمة بالفضة والأحجار الكريمة، تعود لبداية القرن التاسع عشر.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/2.jpg" alt="جنابي 2">
                    <div class="image-overlay">
                        <p>جنبية حميرية منقوشة بحروف قديمة استخدمت في جبلة خلال المناسبات القبلية.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/3.jpeg" alt="جنابي 3">
                    <div class="image-overlay">
                        <p>جنبية تراثية مستوردة تم تعديلها على أيدي صاغة صنعاء بلمسة يمنية فاخرة.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/4.jpg" alt="جنابي 4">
                    <div class="image-overlay">
                        <p>جنبية صيفاني مجنّحة تزينها حبوب ذهبية وتشاكيل دقيقة حول المقبض.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/خ1.jpg" alt="خناجر 1">
                    <div class="image-overlay">
                        <p>خنجر شهير ارتبط بقصة الأسرة الفيومية ويتميّز بمقبض مزخرف.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/خ2.jpeg" alt="خناجر 2">
                    <div class="image-overlay">
                        <p>خنجر يماني أصيل يحمل لقب "كالنور" نسبة لاعتقاد قديم بقدسيته.</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="gallery-column">
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/11.jpeg" alt="سيوف 1">
                    <div class="image-overlay">
                        <p>سيف النوتاء بقرنين مميزين، خفيف الوزن ويستخدم في المواجهات القريبة.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/22.jpg" alt="سيوف 2">
                    <div class="image-overlay">
                        <p>المشمل اليمني بنصل محفور بحزوز القشيب، رمز الفخر القبلي.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/33.jpg" alt="سيوف 3">
                    <div class="image-overlay">
                        <p>سيف نيث مصنوع من الحديد والبرونز بنهاية حادة ومدببة للمبارزات.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/44.jpg" alt="سيوف 4">
                    <div class="image-overlay">
                        <p>الصارم الصمّام بمقبض مطلي بالذهب ومؤخرة مغلقة لثبات القبضة.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/01.jpeg" alt="دروع 1">
                    <div class="image-overlay">
                        <p>درع السلطان مصطفى الثالث بسطح معدني مزخرف ورؤوس نحاسية.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/02.jpeg" alt="دروع 2">
                    <div class="image-overlay">
                        <p>درع طروادي قديم حمله البحارة في معارك المتوسط.</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="gallery-column">
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/50.jpeg" alt="بنادق 1">
                    <div class="image-overlay">
                        <p>جرمل ألماني بتركيبة خشبية وحديدية متينة دخل اليمن مع بدايات القرن العشرين.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/10.jpeg" alt="بنادق 2">
                    <div class="image-overlay">
                        <p>جرمل ميداني اشتهر لدى المقاومين في تهامة بصلابته ودقة رميه.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/20.jpeg" alt="بنادق 3">
                    <div class="image-overlay">
                        <p>بندقية جرمل استخدمها محاربو جبال ريمة لحماية القوافل.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/30.jpeg" alt="بنادق 4">
                    <div class="image-overlay">
                        <p>بندقية محمد ناصر الشميري، أحد أشهر صنّاع السلاح في اليمن التاريخي.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/03.jpg" alt="دروع 3">
                    <div class="image-overlay">
                        <p>درع منقوش بعبارات تحفيزية للمحاربين في جبال اليمن.</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../اسلحه/04.jpeg" alt="دروع 4">
                    <div class="image-overlay">
                        <p>درع عثماني يعود للقرن الخامس عشر بلمسات فنية دقيقة.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <?php if (!empty($dynamicItems)) : ?>
        <section class="dynamic-section">
            <h2>إضافات المسؤول</h2>
            <p>عناصر جديدة تمت إضافتها من لوحة الإدارة وتعرض أحدث الاكتشافات أو المقتنيات.</p>
            <div class="dynamic-grid">
                <?php foreach ($dynamicItems as $item) : ?>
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