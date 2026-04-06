<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// التحقق من وجود ID في الرابط (Ensure ID is present and numeric)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: recipes.php');
    exit;
}

$id = $_GET['id'];

// استرجاع الوصفة واسم الكاتب بناءً على رقم الوصفة
$stmt = $pdo->prepare("SELECT r.*, u.name as author_name FROM recipes r JOIN users u ON r.user_id = u.id WHERE r.id = ?");
$stmt->execute([$id]);
$recipe = $stmt->fetch();

// لو مفيش وصفة بنفس الرقم (If recipe doesn't exist)
if (!$recipe) {
    echo "<div class='container'><h2 class='text-center' style='margin-top: 50px;'>عذراً، الوصفة غير موجودة.</h2></div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<main class="container">
    <div class="recipe-details-container">
        <h1 style="text-align: center; margin-bottom: 20px;"><?php echo htmlspecialchars($recipe->title); ?></h1>
        <div class="text-center" style="margin-bottom: 20px;">
            <span class="recipe-category"><?php echo htmlspecialchars($recipe->category); ?></span>
            <p style="color: #888; font-size: 0.9em; margin-top: 10px;">
                الكاتب: <strong><?php echo htmlspecialchars($recipe->author_name); ?></strong> | 
                تاريخ النشر: <?php echo date('Y-m-d', strtotime($recipe->created_at)); ?>
            </p>
        </div>
        
        <img src="uploads/<?php echo htmlspecialchars($recipe->image); ?>" alt="<?php echo htmlspecialchars($recipe->title); ?>" class="recipe-details-img">
        
        <div class="recipe-section">
            <h3>المكونات 🧂</h3>
            <ul style="list-style-type: none; padding: 0;">
                <?php 
                // تقسيم المكونات بأسطر جديدة وعرضها
                $ingredients = explode("\n", trim($recipe->ingredients));
                foreach ($ingredients as $ingredient) {
                    if (trim($ingredient) !== '') {
                        echo "<li style='margin-bottom: 10px; padding-right: 15px; position: relative;'>▪ " . nl2br(htmlspecialchars($ingredient)) . "</li>";
                    }
                }
                ?>
            </ul>
        </div>
        
        <div class="recipe-section" style="margin-bottom: 40px;">
            <h3>طريقة التحضير 👨‍🍳</h3>
            <ol style="padding-right: 20px; line-height: 1.8;">
                <?php 
                // تقسيم خطوات التحضير وعرضها كقائمة رقمية
                $steps = explode("\n", trim($recipe->steps));
                foreach ($steps as $step) {
                    if (trim($step) !== '') {
                        echo "<li style='margin-bottom: 15px;'>" . nl2br(htmlspecialchars($step)) . "</li>";
                    }
                }
                ?>
            </ol>
        </div>
        
        <div class="text-center" style="margin-top: 40px;">
            <a href="recipes.php" class="btn" style="background-color: #555;">العودة للوصفات</a>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
