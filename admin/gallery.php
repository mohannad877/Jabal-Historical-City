<?php
require_once '../auth/session_handler.php';
requireLogin('../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
requireAdmin();
require_once '../includes/gallery_items.php';

$categoryConfigs = [
    'clothes' => [
        'label' => 'الملابس الأثرية',
        'upload_dir' => realpath(__DIR__ . '/../Clothes/home/img/') ?: __DIR__ . '/../Clothes/home/img/',
        'relative_dir' => 'Clothes/home/img/',
    ],
    'arms' => [
        'label' => 'الأسلحة القديمة',
        'upload_dir' => realpath(__DIR__ . '/../arms/اسلحه/') ?: __DIR__ . '/../arms/اسلحه/',
        'relative_dir' => 'arms/اسلحه/',
    ],
    'houses' => [
        'label' => 'المباني الأثرية',
        'upload_dir' => realpath(__DIR__ . '/../house/home/img/') ?: __DIR__ . '/../house/home/img/',
        'relative_dir' => 'house/home/img/',
    ],
    'inscriptions' => [
        'label' => 'النقوش القديمة',
        'upload_dir' => realpath(__DIR__ . '/../Inscriptions/img/') ?: __DIR__ . '/../Inscriptions/img/',
        'relative_dir' => 'Inscriptions/img/',
    ],
    'currencies' => [
        'label' => 'العملات القديمة',
        'upload_dir' => realpath(__DIR__ . '/../Currencies/img/') ?: __DIR__ . '/../Currencies/img/',
        'relative_dir' => 'Currencies/img/',
    ],
];

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_item') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = 'رمز الحماية غير صالح.';
    } else {
        $category = $_POST['category'] ?? '';
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!isset($categoryConfigs[$category])) {
            $errors[] = 'فئة غير معروفة.';
        }

        if ($title === '' || $description === '') {
            $errors[] = 'الرجاء إدخال العنوان والوصف.';
        }

        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'الرجاء رفع صورة صالحة.';
        }

        if (!$errors) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, $allowedExtensions, true)) {
                $errors[] = 'صيغة الصورة غير مسموحة.';
            } else {
                $uploadDir = rtrim($categoryConfigs[$category]['upload_dir'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
                    $errors[] = 'تعذر إنشاء مجلد الحفظ.';
                } else {
                    $newFileName = uniqid($category . '_', true) . '.' . $extension;
                    $destination = $uploadDir . $newFileName;
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                        $errors[] = 'تعذر رفع الصورة.';
                    } else {
                        $relativePath = $categoryConfigs[$category]['relative_dir'] . $newFileName;
                        if (addGalleryItem($category, $title, $description, $relativePath)) {
                            $success = 'تمت إضافة العنصر بنجاح.';
                        } else {
                            $errors[] = 'حدث خطأ أثناء حفظ البيانات.';
                            @unlink($destination);
                        }
                    }
                }
            }
        }
    }
}

$itemsByCategory = [];
foreach ($categoryConfigs as $key => $config) {
    $itemsByCategory[$key] = getGalleryItems($key);
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة إدارة المعرض</title>
    <link rel="stylesheet" href="../css/footer.css">
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            background: #f4f0e6;
            margin: 0;
            padding: 30px 20px 80px;
            color: #3c2f2f;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(60, 47, 47, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        form {
            border: 1px solid #e0d8cf;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 40px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-family: inherit;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input[type="file"] {
            margin-bottom: 15px;
        }

        button {
            background: linear-gradient(135deg, #8b4513, #6b2f13);
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 999px;
            font-size: 1rem;
            cursor: pointer;
        }

        .messages {
            margin-bottom: 20px;
        }

        .messages p {
            margin: 0 0 10px;
            padding: 12px;
            border-radius: 8px;
        }

        .messages .error {
            background: #ffe6e6;
            color: #8b1a1a;
        }

        .messages .success {
            background: #e6ffed;
            color: #1a8b3a;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .item-card {
            border: 1px solid #ede4d9;
            border-radius: 14px;
            overflow: hidden;
            background: #fff9f2;
            display: flex;
            flex-direction: column;
        }

        .item-card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .item-card .content {
            padding: 12px 14px 18px;
        }

        .item-card h4 {
            margin: 0 0 8px;
        }

        .category-block {
            margin-bottom: 40px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>لوحة إدارة عناصر المعارض</h1>
        <div class="messages">
            <?php foreach ($errors as $error) : ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
            <?php if ($success) : ?>
                <p class="success"><?php echo htmlspecialchars($success); ?></p>
            <?php endif; ?>
        </div>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
            <input type="hidden" name="action" value="add_item">

            <label for="category">الفئة</label>
            <select id="category" name="category" required>
                <option value="">اختر الفئة</option>
                <?php foreach ($categoryConfigs as $key => $config) : ?>
                    <option value="<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars($config['label']); ?></option>
                <?php endforeach; ?>
            </select>

            <label for="title">العنوان</label>
            <input type="text" id="title" name="title" required>

            <label for="description">الوصف</label>
            <textarea id="description" name="description" required></textarea>

            <label for="image">الصورة</label>
            <input type="file" id="image" name="image" accept="image/*" required>

            <button type="submit">إضافة العنصر</button>
        </form>

        <?php foreach ($categoryConfigs as $key => $config) : ?>
            <div class="category-block" id="category-<?php echo htmlspecialchars($key); ?>">
                <h2><?php echo htmlspecialchars($config['label']); ?></h2>
                <?php if (empty($itemsByCategory[$key])) : ?>
                    <p>لا توجد عناصر مضافة من قبل الإدارة حتى الآن.</p>
                <?php else : ?>
                    <div class="items-grid">
                        <?php foreach ($itemsByCategory[$key] as $item) : ?>
                            <div class="item-card">
                                <img src="<?php echo htmlspecialchars('../' . $item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                                <div class="content">
                                    <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                    <p><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>

</html>

