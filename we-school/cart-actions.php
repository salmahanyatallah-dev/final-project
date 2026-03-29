<?php
require_once 'includes/config.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$id = intval($_POST['id'] ?? 0);
$response = ['success' => false];

switch ($action) {
    case 'add':
        $name = $_POST['name'] ?? '';
        $price = floatval($_POST['price'] ?? 0);
        $qty = intval($_POST['qty'] ?? 1);
        
        // Get image from database
        $imgStmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $imgStmt->execute([$id]);
        $img = $imgStmt->fetchColumn() ?? 'https://via.placeholder.com/100';
        
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'image' => $img,
                'quantity' => $qty
            ];
        }
        $response['success'] = true;
        $response['count'] = getCartCount();
        break;
        
    case 'update':
        $change = intval($_POST['change'] ?? 0);
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $change;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
            $response['success'] = true;
        }
        break;
        
    case 'remove':
        unset($_SESSION['cart'][$id]);
        $response['success'] = true;
        break;
        
    case 'fav':
        if (in_array($id, $_SESSION['favorites'])) {
            $_SESSION['favorites'] = array_diff($_SESSION['favorites'], [$id]);
            $response['fav'] = false;
        } else {
            $_SESSION['favorites'][] = $id;
            $response['fav'] = true;
        }
        $response['success'] = true;
        $response['count'] = count($_SESSION['favorites']);
        break;
}

echo json_encode($response);
?>