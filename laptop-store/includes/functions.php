<?php
session_start();

// Load products from JSON
function getProducts() {
    // $json = file_get_contents('../data/products.json');
    $json = file_get_contents(__DIR__ . '/../data/products.json');
    return json_decode($json, true);
}

// Get single product by ID
function getProductById($id) {
    $products = getProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

// Add to cart
function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
    
    return true;
}

// Update cart quantity
function updateCartQuantity($productId, $quantity) {
    if (isset($_SESSION['cart'][$productId])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
    }
}

// Remove from cart
function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

// Get cart items with product details
function getCartItems() {
    $cartItems = [];
    if (isset($_SESSION['cart'])) {
        $products = getProducts();
        foreach ($_SESSION['cart'] as $id => $quantity) {
            foreach ($products as $product) {
                if ($product['id'] == $id) {
                    $product['quantity'] = $quantity;
                    $product['total'] = $product['price'] * $quantity;
                    $cartItems[] = $product;
                    break;
                }
            }
        }
    }
    return $cartItems;
}

// Get cart total
function getCartTotal() {
    $total = 0;
    $cartItems = getCartItems();
    foreach ($cartItems as $item) {
        $total += $item['total'];
    }
    return $total;
}

// Get cart count
function getCartCount() {
    return array_sum($_SESSION['cart'] ?? []);
}

// Set flash message
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Get flash message
function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Search products
function searchProducts($query) {
    $products = getProducts();
    $results = [];
    $query = strtolower($query);
    
    foreach ($products as $product) {
        if (strpos(strtolower($product['name']), $query) !== false ||
            strpos(strtolower($product['description']), $query) !== false) {
            $results[] = $product;
        }
    }
    return $results;
}

// Filter products by price
function filterProductsByPrice($minPrice, $maxPrice) {
    $products = getProducts();
    $results = [];
    
    foreach ($products as $product) {
        if ($product['price'] >= $minPrice && $product['price'] <= $maxPrice) {
            $results[] = $product;
        }
    }
    return $results;
}
?>