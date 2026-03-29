<?php
// admin/delete-product.php - Delete product and its image

require_once '../includes/config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: products-list.php');
    exit;
}

// Get product to find image path
$stmt = $pdo->prepare("SELECT image_path FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product) {
    // Delete image file if exists and not default
    deleteProductImage($product['image_path']);
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: products-list.php?deleted=1');
exit;
?>