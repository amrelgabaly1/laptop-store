<?php 
$pageTitle = "Checkout";
require_once 'includes/header.php'; 

$cartItems = getCartItems();
if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

$cartTotal = getCartTotal();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    
    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($address)) $errors[] = 'Address is required';
    if (!preg_match('/^[0-9+\-\s()]+$/', $phone)) $errors[] = 'Valid phone number is required';
    
    if (empty($errors)) {
        // Clear cart
        unset($_SESSION['cart']);
        
        // Simulate order processing
        $orderId = 'ORD-' . time();
        setFlashMessage('success', "Order #$orderId placed successfully! Thank you for your purchase.");
        $success = "Thank you for your order! Order #$orderId has been placed successfully. We'll send you a confirmation email shortly.";
    } else {
        $error = implode('<br>', $errors);
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold mb-4 text-center">
                <i class="fas fa-credit-card me-3 text-primary"></i>Checkout
            </h1>
            
            <?php if ($success): ?>
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle fa-3x mb-3 d-block"></i>
                    <?php echo $success; ?>
                    <div class="mt-4">
                        <a href="index.php" class="btn btn-primary btn-lg">Continue Shopping</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row">
                    <!-- Order Summary -->
                    <div class="col-lg-4">
                        <div class="card sticky-top" style="top: 20px;">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <?php foreach (array_slice($cartItems, 0, 3) as $item): ?>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><?php echo $item['name']; ?></span>
                                        <span><?php echo $item['quantity']; ?> x $<?php echo number_format($item['price'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($cartItems) > 3): ?>
                                    <div class="text-center text-muted small">... and <?php echo count($cartItems) - 3; ?> more items</div>
                                <?php endif; ?>
                                <hr>
                                <div class="d-flex justify-content-between fs-5 fw-bold">
                                    <span>Total:</span>
                                    <span>$<?php echo number_format($cartTotal, 2); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Checkout Form -->
                    <div class="col-lg-8">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" novalidate>
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Billing Information</h5>
                                </