<?php
require_once 'includes/config.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$id = intval($_POST['id'] ?? 0);
$response = ['success' => false, 'message' => ''];

switch ($action) {
    
    // Add to cart
    case 'add':
        // Get product from database
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        
        if ($product) {
            $qty = intval($_POST['qty'] ?? 1);
            
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] += $qty;
            } else {
                $_SESSION['cart'][$id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $qty
                ];
            }
            $response['success'] = true;
            $response['message'] = 'Added to cart';
            $response['count'] = getCartCount();
        }
        break;
    
    // Update quantity
    case 'update':
        $change = intval($_POST['change'] ?? 0);
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $change;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
            $response['success'] = true;
            $response['count'] = getCartCount();
            $response['total'] = calculateTotal();
        }
        break;
    
    // Remove item
    case 'remove':
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            $response['success'] = true;
            $response['count'] = getCartCount();
            $response['total'] = calculateTotal();
        }
        break;
    
    // Toggle favorite
    case 'fav':
        if (in_array($id, $_SESSION['favorites'])) {
            // Remove from favorites
            $_SESSION['favorites'] = array_diff($_SESSION['favorites'], [$id]);
            $response['fav'] = false;
            $response['message'] = 'Removed from favorites';
        } else {
            // Add to favorites
            $_SESSION['favorites'][] = $id;
            $response['fav'] = true;
            $response['message'] = 'Added to favorites';
        }
        $response['success'] = true;
        $response['count'] = count($_SESSION['favorites']);
        break;
}

echo json_encode($response);

function calculateTotal() {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}
?>