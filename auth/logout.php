<?php
require_once 'session_handler.php';

destroySession();

// إعادة التوجيه للصفحة الرئيسية
header("Location: ../index.php");
exit();
