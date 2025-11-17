<?php
require_once '../config/database.php';
require_once 'session_handler.php';

// إذا كان المستخدم مسجل دخول بالفعل، توجيهه للصفحة الرئيسية
if (isLoggedIn()) {
    header("Location: ../more.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

    // التحقق من البيانات
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'يرجى ملء جميع الحقول';
    } elseif ($password !== $confirm_password) {
        $error = 'كلمة المرور وتأكيد كلمة المرور غير متطابقتين';
    } elseif (strlen($password) < 6) {
        $error = 'يجب أن تكون كلمة المرور 6 أحرف على الأقل';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صحيح';
    } else {
        try {
            $conn = getConnection();

            // التحقق من وجود اسم المستخدم أو البريد الإلكتروني
            $stmt = $conn->prepare("SELECT * FROM signupdata WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);

            if ($stmt->rowCount() > 0) {
                $error = 'اسم المستخدم أو البريد الإلكتروني مستخدم بالفعل';
            } else {
                // تشفير كلمة المرور
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // إدراج المستخدم الجديد
                $stmt = $conn->prepare("INSERT INTO signupdata (username, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$username, $email, $hashed_password]);

                // الحصول على ID المستخدم الجديد
                $user_id = $conn->lastInsertId();

                // إنشاء جلسة تلقائياً بعد التسجيل
                createSession($user_id, $username, $email, false);

                // التوجيه إلى الصفحة المطلوبة
                if (isset($_GET['redirect'])) {
                    // إزالة auth/ من بداية المسار إذا كان موجوداً
                    $redirect = $_GET['redirect'];
                    if (strpos($redirect, 'auth/') === 0) {
                        $redirect = substr($redirect, 5);
                    }
                    // التأكد من أن المسار يبدأ بـ ../
                    if (strpos($redirect, '../') !== 0 && strpos($redirect, '/') !== 0) {
                        $redirect = '../' . $redirect;
                    }
                } else {
                    $redirect = '../more.php';
                }
                header("Location: $redirect");
                exit();
            }
        } catch (PDOException $e) {
            $error = 'حدث خطأ في النظام، يرجى المحاولة لاحقاً';
        }
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد - مكتبة جبلة التاريخية</title>
    <link rel="stylesheet" href="../css/signup.css">
    <link rel="stylesheet" href="../css/footer.css">
</head>

<body>
    <div class="signup-container">
        <h2>إنشاء حساب جديد</h2>

        <?php if (!empty($error)): ?>
            <div class="error-message" style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success-message" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . (isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''); ?>" method="post">
            <div class="input-group">
                <label for="username">اسم المستخدم</label>
                <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="input-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="input-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="input-group">
                <label for="confirm_password">تأكيد كلمة المرور</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit">إنشاء حساب</button>
        </form>
        <div class="login-link">
            <p>لديك حساب بالفعل؟ <a href="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>">تسجيل الدخول</a></p>
        </div>
        <div class="home-link" style="text-align: center; margin-top: 15px;">
            <a href="../index.php" style="color: #8b4513;">العودة للصفحة الرئيسية</a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>

</html>