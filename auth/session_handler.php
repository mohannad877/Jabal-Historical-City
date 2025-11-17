<?php
// ملف إدارة الجلسات والكوكيز

// بدء الجلسة إذا لم تكن قد بدأت
if (session_status() == PHP_SESSION_NONE) {
    // إعدادات أمان الجلسة
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // ضعها على 1 إذا كنت تستخدم HTTPS
    ini_set('session.cookie_samesite', 'Lax');
    session_start();

    // إنشاء رمز CSRF إذا لم يكن موجوداً
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

if (!defined('APP_ADMINS')) {
    define('APP_ADMINS', ['admin', 'mo_361_m']);
}

// التحقق من تسجيل الدخول
function isLoggedIn()
{
    // التحقق من الجلسة أولاً
    if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
        // التحقق من انتهاء الجلسة (24 ساعة)
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 86400)) {
            destroySession();
            return false;
        }
        return true;
    }

    // التحقق من الكوكيز
    if (isset($_COOKIE['user_id']) && isset($_COOKIE['username'])) {
        // استعادة الجلسة من الكوكيز
        $_SESSION['user_id'] = $_COOKIE['user_id'];
        $_SESSION['username'] = $_COOKIE['username'];
        $_SESSION['email'] = isset($_COOKIE['email']) ? $_COOKIE['email'] : '';
        $_SESSION['login_time'] = time();
        return true;
    }

    return false;
}

// إنشاء جلسة تسجيل دخول
function createSession($user_id, $username, $email, $remember = false)
{
    // إنشاء الجلسة
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['login_time'] = time();

    // إذا اختار المستخدم "تذكرني"، إنشاء كوكيز لمدة 30 يوم
    if ($remember) {
        $cookie_time = time() + (30 * 24 * 60 * 60); // 30 يوم
        setcookie('user_id', $user_id, $cookie_time, '/', '', false, true);
        setcookie('username', $username, $cookie_time, '/', '', false, true);
        setcookie('email', $email, $cookie_time, '/', '', false, true);
    }
}

// تدمير الجلسة وتسجيل الخروج
function destroySession()
{
    // مسح الجلسة
    session_unset();
    session_destroy();

    // مسح الكوكيز
    if (isset($_COOKIE['user_id'])) {
        setcookie('user_id', '', time() - 3600, '/');
        setcookie('username', '', time() - 3600, '/');
        setcookie('email', '', time() - 3600, '/');
    }
}

// الحصول على معلومات المستخدم الحالي
function getCurrentUser()
{
    if (isLoggedIn()) {
        return [
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => isset($_SESSION['email']) ? $_SESSION['email'] : ''
        ];
    }
    return null;
}

function isAdmin(): bool
{
    return isLoggedIn() && isset($_SESSION['username']) && in_array($_SESSION['username'], APP_ADMINS, true);
}

function requireAdmin()
{
    if (!isAdmin()) {
        http_response_code(403);
        echo 'هذه الصفحة متاحة للمسؤول فقط.';
        exit();
    }
}

// حماية الصفحة - إعادة توجيه غير المسجلين
function requireLogin($redirect_url = '../auth/login.php')
{
    if (!isLoggedIn()) {
        header("Location: $redirect_url");
        exit();
    }
}
