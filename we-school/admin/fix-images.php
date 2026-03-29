<?php
require_once '../includes/config.php';

// تحديث كل المنتجات اللي صورها مكسورة
$stmt = $pdo->query("SELECT id, name, image FROM products");
$products = $stmt->fetchAll();

$updated = 0;

foreach ($products as $product) {
    // لو الصورة محلية (مش رابط http)، حولها لصورة أونلاين
    if (!str_starts_with($product['image'], 'http')) {
        $newImage = 'https://via.placeholder.com/400x300/6F4E37/FFFFFF?text=' . urlencode($product['name']);
        
        $update = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
        $update->execute([$newImage, $product['id']]);
        $updated++;
        
        echo "✅ تم تحديث: " . $product['name'] . "<br>";
    }
}

echo "<hr>تم تحديث $updated منتج";
echo "<br><a href='../products.php' class='btn btn-dark mt-3'>عرض المنتجات</a>";
?>