<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// حماية الصفحة (Redirect if not logged in)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'يجب تسجيل الدخول أولاً لإضافة وصفة.';
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $ingredients = trim($_POST['ingredients']);
    $steps = trim($_POST['steps']);
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($category) || empty($ingredients) || empty($steps)) {
        $_SESSION['error'] = 'جميع الحقول مطلوبة.';
    } else {
        // التعامل مع رفع الصورة (Image Upload Handling)
        $image_name = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['image']['tmp_name'];
            $file_name = basename($_FILES['image']['name']);
            // أخذ امتداد الملف
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($ext, $allowed_exts)) {
                // التأكد من وجود مجلد الرفع
                if (!file_exists('uploads')) {
                    mkdir('uploads', 0777, true);
                }
                
                // إنشاء اسم فريد للصورة
                $new_file_name = uniqid() . '.' . $ext;
                $target_path = 'uploads/' . $new_file_name;
                
                if (move_uploaded_file($tmp_name, $target_path)) {
                    $image_name = $new_file_name;
                } else {
                    $_SESSION['error'] = 'فشل في رفع الصورة.';
                }
            } else {
                $_SESSION['error'] = 'صيغة الصورة غير مدعومة. يسمح فقط بالصور.';
            }
        } else {
            $_SESSION['error'] = 'يرجى تحميل صورة للوصفة.';
        }

        // الحفظ في قاعدة البيانات إذا لم تحدث أخطاء
        if (!isset($_SESSION['error']) && $image_name !== '') {
            $stmt = $pdo->prepare("INSERT INTO recipes (title, image, ingredients, steps, category, user_id) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $image_name, $ingredients, $steps, $category, $user_id])) {
                $_SESSION['success'] = 'تم نشر الوصفة بنجاح!';
                header('Location: recipes.php');
                exit;
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء حفظ الوصفة في قاعدة البيانات.';
            }
        }
    }
}
?>

<div class="form-container" style="max-width: 600px;">
    <h2>إضافة وصفة جديدة</h2>
    <form action="add-recipe.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>عنوان الوصفة:</label>
            <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($title ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>التصنيف:</label>
            <select name="category" class="form-control" required>
                <option value="أطباق رئيسية">أطباق رئيسية</option>
                <option value="مقبلات">مقبلات</option>
                <option value="حلويات">حلويات</option>
                <option value="مخبوزات">مخبوزات</option>
                <option value="مشروبات">مشروبات</option>
            </select>
        </div>
        <div class="form-group">
            <label>صورة الوصفة:</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>
        <div class="form-group">
            <label>المكونات (مكون في كل سطر):</label>
            <textarea name="ingredients" class="form-control" rows="5" required><?php echo htmlspecialchars($ingredients ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label>خطوات التحضير:</label>
            <textarea name="steps" class="form-control" rows="7" required><?php echo htmlspecialchars($steps ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn" style="width: 100%;">نشر الوصفة</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
