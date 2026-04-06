// التحقق من وجود عنصر العرض الخاص بـ Three.js في الصفحة (Check if three-container exists)
const container = document.getElementById('three-container');

if (container) {
    // 1- إعداد المشهد الأساسي (Setup Scene)
    const scene = new THREE.Scene();
    
    // 2- إعداد الكاميرا (Setup Camera)
    const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.z = 5;

    // 3- إعداد المُصيّر للحاويات (Setup Renderer)
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true }); // alpha: true لجعل الخلفية شفافة
    renderer.setSize(container.clientWidth, container.clientHeight);
    container.appendChild(renderer.domElement);

    // 4- إنشاء كائن ثلاثي الأبعاد هندسي يمثل طبق (Create 3D Geometry representing a plate/donut)
    const geometry = new THREE.TorusGeometry(10, 3, 16, 100); 
    
    // إعطاء الكائن مادة وملمس ولون (Material)
    const material = new THREE.MeshStandardMaterial({ 
        color: 0xff6b6b, // لون متناسق مع تصميم الموقع
        roughness: 0.4,
        metalness: 0.1,
        wireframe: false
    });

    const foodObject = new THREE.Mesh(geometry, material);
    scene.add(foodObject);

    // 5- إضافة الإضاءة للمشهد (Add Lighting)
    // إضاءة محيطة (Ambient Light)
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);

    // إضاءة موجهة (Point Light)
    const pointLight = new THREE.PointLight(0xffffff, 1);
    pointLight.position.set(5, 5, 5);
    scene.add(pointLight);

    // 6- دالة تحريك الانيميشن (Animation Loop)
    function animate() {
        requestAnimationFrame(animate);

        // دوران الكائن (Rotate the object smoothly)
        foodObject.rotation.x += 0.01;
        foodObject.rotation.y += 0.005;

        renderer.render(scene, camera);
    }
    animate();

    // 7- دالة للتجاوب مع تغير حجم الشاشة (Handle Window Resize)
    window.addEventListener('resize', () => {
        if(container.clientWidth > 0) {
            const width = container.clientWidth;
            const height = container.clientHeight;
            
            renderer.setSize(width, height);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
        }
    });

    // مقاس مبدئي للكائن
    foodObject.scale.set(0.15, 0.15, 0.15);
}
