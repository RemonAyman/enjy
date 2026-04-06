<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// توجيه المستخدم لو كان مسجل الدخول بالفعل
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // فحص الحقول (Validation Inputs)
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = 'الرجاء تعبئة جميع الحقول المطلوبة.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'صيغة البريد الإلكتروني غير صحيحة.';
    } elseif ($password !== $confirm_password) {
        $_SESSION['error'] = 'كلمتي المرور غير متطابقتين.';
    } elseif (strlen($password) < 6) {
        $_SESSION['error'] = 'كلمة المرور يجب أن تتكون من 6 أحرف على الأقل.';
    } else {
        // التحقق من أن البريد الإلكتروني غير مكرر
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = 'هذا البريد الإلكتروني مسجل مسبقاً.';
        } else {
            // تشفير كلمة المرور (Hashing Password)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                $_SESSION['success'] = 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.';
                header('Location: login.php');
                exit;
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء إنشاء الحساب، يرجى المحاولة لاحقاً.';
            }
        }
    }
}
?>

<div class="form-container">
    <h2>إنشاء حساب جديد</h2>
    <form id="register-form" action="register.php" method="POST">
        <div class="form-group">
            <label>الاسم الكامل:</label>
            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($name ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>البريد الإلكتروني:</label>
            <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>كلمة المرور:</label>
            <input type="password" name="password" id="password" class="form-control" required minlength="6">
        </div>
        <div class="form-group">
            <label>تأكيد كلمة المرور:</label>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required minlength="6">
        </div>
        <button type="submit" class="btn" style="width: 100%;">تسجيل</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
