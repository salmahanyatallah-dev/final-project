<?php
// admin/products-list.php - List all products with images

require_once '../includes/config.php';

// Get all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Products | Black Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --coffee-primary: #6F4E37; --coffee-dark: #3E2723; }
        .bg-coffee { background: linear-gradient(135deg, var(--coffee-dark) 0%, var(--coffee-primary) 100%); }
        .product-thumb { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-coffee">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-cup-hot-fill me-2"></i>Black Coffee Admin</a>
        <div>
            <a href="add-product.php" class="btn btn-success btn-sm me-2"><i class="bi bi-plus-lg"></i> Add Product</a>
            <a href="../index.php" class="btn btn-outline-light btn-sm">View Site</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2 class="mb-4">All Products</h2>
    
    <div class="card shadow">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image Path</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <?php echo displayProductImage($product['image_path'], $product['name'], 'product-thumb'); ?>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                            <br><small class="text-muted">ID: <?php echo $product['id']; ?></small>
                        </td>
                        <td><?php echo ucfirst($product['category']); ?></td>
                        <td><?php echo number_format($product['price'], 2); ?> AED</td>
                        <td><?php echo $product['stock']; ?></td>
                        <td><code class="small"><?php echo htmlspecialchars($product['image_path']); ?></code></td>
                        <td>
                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="delete-product.php?id=<?php echo $product['id']; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete <?php echo $product['name']; ?>?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>