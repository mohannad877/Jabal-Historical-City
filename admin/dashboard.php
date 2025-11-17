<?php
require_once '../auth/session_handler.php';
requireLogin('../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
requireAdmin();
require_once '../includes/gallery_items.php';

$user = getCurrentUser();
$counts = getGalleryCounts();
$recentItems = getRecentGalleryItems(6);

$categoryConfigs = [
    'clothes' => [
        'label' => 'الملابس الأثرية',
        'manage_link' => 'gallery.php#category-clothes',
        'view_link' => '../Clothes/home/home.php',
    ],
    'arms' => [
        'label' => 'الأسلحة القديمة',
        'manage_link' => 'gallery.php#category-arms',
        'view_link' => '../arms/home/home.php',
    ],
    'houses' => [
        'label' => 'المباني الأثرية',
        'manage_link' => 'gallery.php#category-houses',
        'view_link' => '../house/home/home.php',
    ],
    'inscriptions' => [
        'label' => 'النقوش القديمة',
        'manage_link' => 'gallery.php#category-inscriptions',
        'view_link' => '../Inscriptions/home.php',
    ],
    'currencies' => [
        'label' => 'العملات القديمة',
        'manage_link' => 'gallery.php#category-currencies',
        'view_link' => '../Currencies/home/home.php',
    ],
];

$totalItems = array_sum($counts);
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الإدارة</title>
    <link rel="stylesheet" href="../css/footer.css">
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            margin: 0;
            background: #f7f3ed;
            color: #3f2f2f;
        }

        .page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px 80px;
        }

        header {
            background: linear-gradient(135deg, #8b4513, #4e2c17);
            color: #fff;
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 15px 40px rgba(75, 38, 20, 0.2);
        }

        header h1 {
            margin: 0 0 10px;
            font-size: 2rem;
        }

        header p {
            margin: 0;
            color: rgba(255, 255, 255, 0.85);
        }

        .quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .quick-actions a {
            background: #fff;
            color: #8b4513;
            padding: 10px 18px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .quick-actions a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .stat-card h3 {
            margin: 0;
            font-size: 1rem;
            color: #6b4b3a;
        }

        .stat-card .count {
            font-size: 2rem;
            font-weight: bold;
            color: #8b4513;
        }

        .stat-card .actions {
            margin-top: 8px;
            display: flex;
            gap: 10px;
        }

        .stat-card .actions a {
            font-size: 0.9rem;
            color: #8b4513;
            text-decoration: none;
        }

        .recent-panel {
            background: #fff;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.07);
        }

        .recent-panel h2 {
            margin-top: 0;
        }

        .recent-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .recent-item {
            display: flex;
            gap: 15px;
            align-items: center;
            border-bottom: 1px solid #f0e4d7;
            padding-bottom: 12px;
        }

        .recent-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .recent-thumb {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .recent-meta h4 {
            margin: 0;
            font-size: 1rem;
        }

        .recent-meta p {
            margin: 4px 0 0;
            font-size: 0.9rem;
            color: #6b4b3a;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(139, 69, 19, 0.1);
            color: #8b4513;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.85rem;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            .recent-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .recent-thumb {
                width: 100%;
                height: 160px;
            }
        }
    </style>
</head>

<body>
    <div class="page">
        <header>
            <h1>مرحباً <?php echo htmlspecialchars($user['username']); ?></h1>
            <p>لوحة التحكم الكاملة لإدارة معارض مدينة جبلة التاريخية</p>
            <div class="quick-actions">
                <a href="gallery.php">إضافة / إدارة العناصر</a>
                <a href="../auth/logout.php">تسجيل الخروج</a>
                <a href="../more.php">عرض الموقع كزائر</a>
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <h3>إجمالي العناصر</h3>
                <div class="count"><?php echo $totalItems; ?></div>
                <p>جميع الإضافات من لوحة التحكم</p>
            </div>
            <?php foreach ($categoryConfigs as $key => $config) : ?>
                <div class="stat-card">
                    <h3><?php echo htmlspecialchars($config['label']); ?></h3>
                    <div class="count"><?php echo $counts[$key] ?? 0; ?></div>
                    <div class="actions">
                        <a href="<?php echo htmlspecialchars($config['manage_link']); ?>">إدارة</a>
                        <a href="<?php echo htmlspecialchars($config['view_link']); ?>" target="_blank">عرض</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="recent-panel">
            <h2>أحدث الإضافات</h2>
            <?php if (empty($recentItems)) : ?>
                <p>لا توجد إضافات بعد. ابدأ بإضافة العناصر من لوحة الإدارة.</p>
            <?php else : ?>
                <ul class="recent-list">
                    <?php foreach ($recentItems as $item) : ?>
                        <li class="recent-item">
                            <img src="<?php echo htmlspecialchars('../' . $item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="recent-thumb">
                            <div class="recent-meta">
                                <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                <p>
                                    <span class="badge"><?php echo htmlspecialchars($categoryConfigs[$item['category']]['label'] ?? $item['category']); ?></span>
                                    – <?php echo date('Y-m-d H:i', strtotime($item['created_at'])); ?>
                                </p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>

</html>

