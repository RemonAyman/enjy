<?php require_once 'includes/db.php'; ?>
<?php require_once 'includes/header.php'; ?>

<main class="container">
    <section class="hero">
        <h1>مرحباً بك في موقع وصفاتي 🍳</h1>
        <p>اكتشف أشهى الوصفات وشارك وصفاتك المفضلة مع العالم!</p>
        
        <!-- حاوية الكائن ثلاثي الأبعاد (Three.js Container) -->
        <div id="three-container" class="three-container"></div>
        
        <br>
        <a href="recipes.php" class="btn">استعرض الوصفات الآن</a>
    </section>
</main>

<!-- استدعاء ملف الثري جي اس الخاص بالصفحة الرئيسية -->
<script src="assets/js/three-scene.js"></script>

<?php require_once 'includes/footer.php'; ?>
