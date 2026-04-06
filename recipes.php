<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// استرجاع جميع الوصفات من الأحدث للأقدم
$stmt = $pdo->query("SELECT r.*, u.name as author_name FROM recipes r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC");
$recipes = $stmt->fetchAll();
?>

<main class="container">
    <h2 style="text-align: center; margin: 40px 0;">أحدث الوصفات 🍽️</h2>
    
    <?php if(count($recipes) > 0): ?>
        <div class="recipes-grid">
            <?php foreach($recipes as $recipe): ?>
                <div class="recipe-card">
                    <img src="uploads/<?php echo htmlspecialchars($recipe->image); ?>" alt="<?php echo htmlspecialchars($recipe->title); ?>" class="recipe-img">
                    <div class="recipe-info">
                        <span class="recipe-category"><?php echo htmlspecialchars($recipe->category); ?></span>
                        <h3 class="recipe-title"><?php echo htmlspecialchars($recipe->title); ?></h3>
                        <p style="font-size: 0.9em; color: gray;">بواسطة: <?php echo htmlspecialchars($recipe->author_name); ?></p>
                        <br>
                        <a href="recipe-details.php?id=<?php echo $recipe->id; ?>" class="btn" style="display: block; text-align: center;">عرض الوصفة</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center" style="margin: 50px 0;">
            <p>لا توجد وصفات مضافة حالياً.</p>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="add-recipe.php" class="btn mt-2" style="margin-top: 15px;">كن أول من يضيف وصفة!</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>
