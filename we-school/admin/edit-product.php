<?php
require_once '../includes/config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: ../products.php');
    exit;
}

// جلب بيانات المنتج
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: ../products.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $stock = intval($_POST['stock'] ?? 100);
    $image = trim($_POST['image'] ?? '');
    
    if (empty($image)) {
        $image = $product['image']; // احتفظ بالصورة القديمة
    }
    
    if (empty($name) || $price <= 0) {
        $error = 'اكتب اسم المنتج والسعر';
    } else {
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, image=?, stock=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $category, $image, $stock, $id]);
        $success = 'تم التحديث بنجاح!';
        
        // تحديث البيانات المعروضة
        $product['image'] = $image;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل منتج</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">✏️ تعديل: <?php echo $product['name']; ?></h4>
                </div>
                <div class="card-body">
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <!-- الصورة الحالية -->
                    <div class="text-center mb-4">
                        <p class="text-muted">الصورة الحالية:</p>
                        <img src="<?php echo $product['image']; ?>" style="max-width: 300px; max-height: 200px;" class="img-thumbnail">
                    </div>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">اسم المنتج</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">الوصف</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo $product['description']; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">السعر</label>
                                <input type="number" name="price" class="form-control" step="0.01" value="<?php echo $product['price']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">المخزون</label>
                                <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">التصنيف</label>
                            <input type="text" name="category" class="form-control" value="<?php echo $product['category']; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">رابط الصورة الجديدة (أونلاين)</label>
                            <input type="url" name="image" class="form-control" value="<?php echo $product['image']; ?>" placeholder="https://...">
                            <div class="form-text">سيبها زي ما هي لو مش عايز تغير الصورة</div>
                        </div>
                        
                        <button type="submit" class="btn btn-dark w-100">💾 حفظ التغييرات</button>
                        <a href="../products.php" class="btn btn-outline-secondary w-100 mt-2">🔙 رجوع</a>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>