<?php
require_once '../../auth/session_handler.php';
requireLogin('../../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
require_once '../../includes/gallery_items.php';
$user = getCurrentUser();
$dynamicClothes = getGalleryItems('clothes');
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
    <h1>معرض الملابس اليمنية التاريخية - مرحباً <?php echo htmlspecialchars($user['username']); ?></h1>
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="../../auth/logout.php" style="background: #d9534f; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;">تسجيل الخروج</a>
    </div>
    <div class="gallery-container">
        <!-- العمود الأيمن -->
        <div class="gallery-column">
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/1.jpeg" alt="صورة 1">
                    <div class="image-overlay">
                        <p>هاذا زي يمني وهو جزء من لباس العروس ايضا يسمى 'الزنة'او'الستار'ويتكون من عده قطع الثوب وهو قماش طويل مطرز ومزين بششكل كثيف والشال وهو قطعه قماش تضع في الراس والحزام يلف حول الخصر لتثبيت الثوب والحلى تشمل الاقراط والقلائد والاساور والخواتم وايضا في بعض المناطق يظاف له خنجر ويعكس المكانة الاجتماعية </p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/2.jpg" alt="صورة 2">
                    <div class="image-overlay">
                        <p>هاذا زي يمني له نقوش وزخارف وتتميز الزنه بنقوشها وزخارفها المعقده التي تختلف من منطقة الى اخرى تستخدم فيها الاوان الزاهية مثل الاحمر والاخضر والاصفر والذهبي والاسود يصنع من اقمشه مختلفه مثل القطن والحرير او الشيفون وتستخدم مثل الخيوط الفظية والخرز يرتدي في اثناء الاعراس ومهم لللزي الثقافي واكثر المناطق التي كانت يرتدي بها هي جبلة القديمة وصنعاء</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/3.jpeg" alt="صورة 3">
                    <div class="image-overlay">
                        <p>هاذا زي يمني وهو جزء من لباس العروس ايضا يسمى 'الزنة'او'الستار'ويستخدم في الاعراس ويتكون من عده اقمشه قماش طويل وزي وستار وحزام ايضا كما ان يلبس معه خنجر يمثل ثقافات البلد وايضا يلبس معه اكسسوارات خفيفة كخلاخل وغيرها للزينة اليمنية القديمه والحزامات</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- العمود الأيسر -->
        <div class="gallery-column">
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/4.jpeg" alt="صورة 4">
                    <div class="image-overlay">
                        <p>هاذا زي يمني وهو جزء من لباس العروس ايضا يسمى 'الزنة'او'الستار'ويستخدم في الاعراس ويتكون من عده اقمشه قماش طويل وزي وستار وحزام ايضا كما ان يلبس معه خنجر يمثل ثقافات البلد واما بالنسبه لزي الولد يكون عبارة عن معوز وجمبية وشال وحزام يلبس مع الجمبيه ويكون اما بشكل جانبي او شكل طولي ويلبس بالمناسبات والمهرجانات</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/5.jpeg" alt="صورة 5">
                    <div class="image-overlay">
                        <p> هاذا زي يمني وهو جزء من لباس العروس ايضا يسمى 'الزنة'او'الستار'ويتكون من عده قطع الثوب وهو قماش طويل مطرز ومزين بششكل كثيف والشال وهو قطعه قماش تضع في الراس والحزام يلف حول الخصر لتثبيت الثوب والحلى تشمل الاقراط والقلائد والاساور والخواتم وايضا في بعض المناطق يظاف له خنجر ويعكس المكانة الاجتماعية </p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/6.jpg" alt="صورة 6">
                    <div class="image-overlay">
                        <p>هاذا زي يمني يعرف بالمعوز ايضا هو قطعه قماش قطنية كبيرة وملونه يتم لفها حول الخصر بحيث تغطي الجزء السفلي من الجسم ويعتبر المعوز جزء اساسي من اللباس التقليدي في اليمن والجنبية هي خنجر يحملة الرجال كجزء من زيهم التقليدي وهي رمز للقوه والشجاعه وتصنع من معادن مختلفه</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- العمود ث -->
        <div class="gallery-column">
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/7.jpeg" alt="صورة 7">
                    <div class="image-overlay">
                        <p>هاذا زي يمني له نقوش وزخارف وتتميز الزنه بنقوشها وزخارفها المعقده التي تختلف من منطقة الى اخرى تستخدم فيها الاوان الزاهية مثل الاحمر والاخضر والاصفر والذهبي والاسود يصنع من اقمشه مختلفه مثل القطن والحرير او الشيفون وتستخدم مثل الخيوط الفظية والخرز يرتدي في اثناء الاعراس ومهم لللزي الثقافي واكثر المناطق التي كانت يرتدي بها هي جبلة القديمة وصنعاء</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/8.jpg" alt="صورة 8">
                    <div class="image-overlay">
                        <p>هاذا زي يمني يعرف بالمقطب ايضا هو قطعتين من القماش قطنية كبيرة وملونه يتم لفها حول الخصر وتلبس الشميز التابع لها بحيث تغطي الجزء السفلي من الجسم ويعتبر المقطب جزء اساسي من اللباس التقليدي في اليمن والجنبية هي خنجر يحملة الرجال كجزء من زيهم التقليدي وهي رمز للقوه والشجاعه وتصنع من معادن مختلفه ايضاء يلبس بحزام يكون حامل للرصاص القديم ورصاص الجرامل والبندقيه القديمه</p>
                    </div>
                </a>
            </div>
            <div class="image-container">
                <a href="#" class="image-link">
                    <img src="../home/img/9.jpeg" alt="صورة 9">
                    <div class="image-overlay">
                        <p>هاذا زي يمني يعرف بالثوب ايضا هو قطعه قماش كبيرة وملونه يتم لبسها ويعتبر الثوب جزء اساسي من اللباس التقليدي في اليمن والجنبية هي خنجر يحملة الرجال كجزء من زيهم التقليدي وهي رمز للقوه والشجاعه وتصنع من معادن مختلفه ايضاء يلبس بحزام يكون حامل للرصاص القديم ورصاص الجرامل والبندقيه القديمه يتم لفها حول الخصر ويعتبر الثوب جزء اساسي من اللباس التقليدي في اليمن والجنبية هي خنجر يحملة الرجال كجزء من زيهم التقليدي وهي رمز للقوه والشجاعه وتصنع من معادن مختلفه ويلبس مع شال اما ان يكون ك عمامه وقبع ويلبس اغلب القضات حاليا مثل هاذا اللبس اليمني التقليدي القديم </p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <?php if (!empty($dynamicClothes)) : ?>
        <section class="dynamic-section">
            <h2>إضافات الإدارة</h2>
            <p>آخر الأزياء التي تمت إضافتها من خلال لوحة التحكم.</p>
            <div class="dynamic-grid">
                <?php foreach ($dynamicClothes as $item) : ?>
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