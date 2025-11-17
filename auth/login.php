<?php
require_once '../config/database.php';
require_once 'session_handler.php';
require_once '../includes/password_utils.php';

// إذا كان المستخدم مسجل دخول بالفعل، توجيهه للصفحة الرئيسية
if (isLoggedIn()) {
    header("Location: ../more.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $remember = isset($_POST['remember']) ? true : false;

    if (empty($username) || empty($password)) {
        $error = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    } else {
        try {
            $conn = getConnection();

            $user = fetchSignupUser($conn, $username);
            $login_success = false;

            if ($user && password_verify($password, $user['password'])) {
                $login_success = true;
            } else {
                $legacyUser = fetchLegacyUser($conn, $username);
                if ($legacyUser) {
                    $migrated = upgradeLegacyUser($conn, $legacyUser, $password);
                    if ($migrated) {
                        $user = $migrated;
                        $login_success = true;
                    }
                }
            }

            if ($login_success && $user) {
                if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE signupdata SET password = ? WHERE id = ?");
                    $stmt->execute([$newHash, $user['id']]);
                    $user['password'] = $newHash;
                }
                // نجح تسجيل الدخول
                $user_id = isset($user['id']) ? $user['id'] : 0;
                $email = isset($user['email']) ? $user['email'] : '';

                createSession($user_id, $username, $email, $remember);

                // التوجيه إلى الصفحة المطلوبة أو الصفحة الرئيسية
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
            } else {
                $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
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
    <title>تسجيل الدخول - مكتبة جبلة التاريخية</title>
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/footer.css">
</head>

<body>
    <div class="login-container">
        <h2>تسجيل الدخول</h2>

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
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="input-group" style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" id="remember" name="remember" style="width: auto;">
                <label for="remember" style="margin: 0;">تذكرني لمدة 30 يوم</label>
            </div>
            <button type="submit">دخول</button>
        </form>
        <div class="signup-link">
            <p>ليس لديك حساب؟ <a href="signup.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>">إنشاء حساب جديد</a></p>
        </div>
        <div class="home-link" style="text-align: center; margin-top: 15px;">
            <a href="../index.php" style="color: #8b4513;">العودة للصفحة الرئيسية</a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>

</html>