<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// توجيه لو كان مسجل دخول
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // التأكد من ملء الحقول
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'الرجاء إدخال البريد الإلكتروني وكلمة المرور.';
    } else {
        // البحث عن المستخدم باستخدام البريد (Prepared Statement to prevent SQL Injection)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // مطابقة كلمة المرور المدخلة مع المشفرة في الداتابيز
        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;
            $_SESSION['success'] = 'مرحباً بك مجدداً ' . htmlspecialchars($user->name) . '!';
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['error'] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
        }
    }
}
?>

<div class="form-container">
    <h2>تسجيل الدخول</h2>
    <form action="login.php" method="POST">
        <div class="form-group">
            <label>البريد الإلكتروني:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>كلمة المرور:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">دخول</button>
    </form>
    <div class="text-center" style="margin-top: 15px;">
        <p>ليس لديك حساب؟ <a href="register.php" style="color: var(--btn-bg);">سجل الآن</a></p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
