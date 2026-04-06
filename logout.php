<?php
session_start();
session_unset(); // إزالة كل بيانات الجلسة (Clear session variables)
session_destroy(); // تدمير الجلسة تماماً (Destroy the session)

// بدء جلسة جديدة فقط لإظهار رسالة النجاح
session_start();
$_SESSION['success'] = 'تم تسجيل الخروج بنجاح.';
header('Location: index.php');
exit;
?>
