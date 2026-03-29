<?php 
require_once 'includes/header.php'; 

$id = (int)($_GET['id'] ?? 0);
$product = getProductById($id);

if (!$product) {
    setFlashMessage('danger', 'Product not found!');
    header('Location: products.php');
    exit;
}

$pageTitle = $product['name'];
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6">
            <div class="position-relative">
                <img src="<?php echo $product['image']; ?>" class="img-fluid rounded shadow-lg" alt="<?php echo $product['name']; ?>" style="height: 500px; object-fit: cover;">
            </div>
        </div>
        
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold mb-4"><?php echo $product['name']; ?></h1>
            <div class="mb-4">
                <span class="h2 text-primary fw-bold">$<?php echo number_format($product['price'], 2); ?></span>
                <?php if ($product['stock'] > 0): ?>
                    <span class="badge bg-success ms-3">In Stock (<?php echo $product['stock']; ?>)</span>
                <?php else: ?>
                    <span class="badge bg-danger ms-3">Out of Stock</span>
                <?php endif; ?>
            </div>
            
            <div class="mb-4">
                <h5>Product Details:</h5>
                <p><?php echo nl2br($product['description']); ?></p>
            </div>
            
            <?php if ($product['stock'] > 0): ?>
                <form method="GET" class="mb-4">
                    <div class="row align-items-end g-3">
                        <div class="col-md-4">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                        </div>
                        <div class="col-md-8">
                            <button type="submit" name="add" value="<?php echo $product['id']; ?>" class="btn btn-primary btn-lg w-100 btn-add-cart">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    </div>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg w-100" disabled>
                    <i class="fas fa-ban me-2"></i>Out of Stock
                </button>
            <?php endif; ?>
            
            <div class="row text-center">
                <div class="col-4">
                    <div class="border-end">
                        <i class="fas fa-shipping-fast fa-2x text-primary mb-2"></i>
                        <div>Free Shipping</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="border-end">
                        <i class="fas fa-sync-alt fa-2x text-primary mb-2"></i>
                        <div>1 Year Warranty</div>
                    </div>
                </div>
                <div class="col-4">
                    <i class="fas fa-undo fa-2x text-primary mb-2"></i>
                    <div>30 Day Return</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<?php
// Handle add to cart
if (isset($_GET['add']) && $product['stock'] > 0) {
    $quantity = (int)($_GET['quantity'] ?? 1);
    if ($quantity > 0 && $quantity <= $product['stock']) {
        addToCart($product['id'], $quantity);
        setFlashMessage('success', $quantity . ' x ' . $product['name'] . ' added to cart!');
    }
}
?>