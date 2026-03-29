<?php
// includes/functions.php - Helper functions for image handling

/**
 * Upload product image to server
 * @param array $file $_FILES array element
 * @param string $uploadDir Directory to save image (relative to root)
 * @return array ['success' => bool, 'path' => string, 'error' => string]
 */
function uploadProductImage($file, $uploadDir = 'assets/images/products/') {
    $result = ['success' => false, 'path' => '', 'error' => ''];
    
    // Check if upload directory exists, create if not
    $fullUploadDir = __DIR__ . '/../' . $uploadDir;
    if (!file_exists($fullUploadDir)) {
        mkdir($fullUploadDir, 0755, true);
    }
    
    // Validate file
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'No file uploaded or upload error occurred';
        return $result;
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        $result['error'] = 'Invalid file type. Only JPG, PNG, GIF, and WebP allowed.';
        return $result;
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        $result['error'] = 'File too large. Maximum size is 5MB.';
        return $result;
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('product_', true) . '.' . strtolower($extension);
    $destination = $fullUploadDir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $result['success'] = true;
        $result['path'] = $uploadDir . $filename;
    } else {
        $result['error'] = 'Failed to move uploaded file';
    }
    
    return $result;
}

/**
 * Delete product image from server
 * @param string $imagePath Path stored in database
 * @return bool
 */
function deleteProductImage($imagePath) {
    // Don't delete default image
    if (strpos($imagePath, 'default') !== false) {
        return true;
    }
    
    $fullPath = __DIR__ . '/../' . $imagePath;
    if (file_exists($fullPath)) {
        return unlink($fullPath);
    }
    return false;
}

/**
 * Get product image URL with fallback
 * @param string $imagePath Path from database
 * @return string Full URL or path for display
 */
function getProductImageUrl($imagePath) {
    // If path is empty or null, return default
    if (empty($imagePath)) {
        return 'assets/images/default-product.jpg';
    }
    
    // Check if file exists
    $fullPath = __DIR__ . '/../' . $imagePath;
    if (!file_exists($fullPath)) {
        return 'assets/images/default-product.jpg';
    }
    
    return $imagePath;
}

/**
 * Display product image HTML with error handling
 * @param string $imagePath Database path
 * @param string $alt Alt text
 * @param string $class CSS classes
 * @return string HTML img tag
 */
function displayProductImage($imagePath, $alt = 'Product', $class = '') {
    $src = getProductImageUrl($imagePath);
    $placeholder = "https://via.placeholder.com/400x300/6F4E37/FFFFFF?text=" . urlencode($alt);
    
    return sprintf(
        '<img src="%s" alt="%s" class="%s" onerror="this.onerror=null; this.src=\'%s\';" loading="lazy">',
        htmlspecialchars($src),
        htmlspecialchars($alt),
        htmlspecialchars($class),
        $placeholder
    );
}
?>