<?php
require_once '../includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $stock = intval($_POST['stock'] ?? 100);
    
    // الصورة من رابط أونلاين
    $image = trim($_POST['image'] ?? '');
    if (empty($image)) {
        $image = 'https://via.placeholder.com/400x300/6F4E37/FFFFFF?text=' . urlencode($name);
    }
    
    if (empty($name) || $price <= 0) {
        $error = 'اكتب اسم المنتج والسعر';
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, image, stock) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $category, $image, $stock]);
        $success = 'تم إضافة المنتج بنجاح!';
    }
}

// جلب التصنيفات الحالية
$categories = $pdo->query("SELECT DISTINCT category FROM products")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">➕ إضافة منتج جديد</h4>
                </div>
                <div class="card-body">
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">اسم المنتج *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">الوصف</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">السعر (درهم) *</label>
                                <input type="number" name="price" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">المخزون</label>
                                <input type="number" name="stock" class="form-control" value="100">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">التصنيف</label>
                            <input type="text" name="category" class="form-control" list="cats" placeholder="مثال: coffee, drinks, milkshake">
                            <datalist id="cats">
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat; ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">رابط الصورة (أونلاين)</label>
                            <input type="url" name="image" class="form-control" placeholder="https://example.com/image.jpg">
                            <div class="form-text text-muted">
                                سيبها فاضية وهنحط صورة تلقائية | أو حط رابط صورة من Unsplash أو أي موقع
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-dark w-100">💾 حفظ المنتج</button>
                        <a href="../products.php" class="btn btn-outline-secondary w-100 mt-2">🔙 رجوع للمنتجات</a>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>