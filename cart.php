<?php 
$pageTitle = "Shopping Cart";
require_once 'includes/header.php'; 

$cartItems = getCartItems();
$cartTotal = getCartTotal();
$cartCount = getCartCount();
?>

<div class="container my-5">
    <div class="row">
        <div class="col">
            <h1 class="display-5 fw-bold mb-4">
                <i class="fas fa-shopping-cart me-3 text-primary"></i>Shopping Cart
            </h1>
        </div>
    </div>

    <?php if (empty($cartItems)): ?>
        <div class="row justify-content-center">
            <div class="col-md-8 text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
                <a href="products.php" class="btn btn-primary btn-lg">Continue Shopping</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table cart-table">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr class="cart-item align-middle">
                                    <td class="w-25">
                                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="img-thumbnail" style="width: 80px;">
                                        <div class="ms-3">
                                            <h6><?php echo $item['name']; ?></h6>
                                        </div>
                                    </td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <button class="btn btn-outline-secondary quantity-btn me-2" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <span id="qty-<?php echo $item['id']; ?>" class="mx-2"><?php echo $item['quantity']; ?></span>
                                            <button class="btn btn-outline-secondary quantity-btn ms-2" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="fw-bold text-primary">$<?php echo number_format($item['total'], 2); ?></td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="remove_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="remove" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal (<?php echo $cartCount; ?> items):</span>
                            <span class="fw-bold">$<?php echo number_format($cartTotal, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span>Shipping:</span>
                            <span class="text-success">FREE</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4 fs-4 fw-bold">
                            <span>Total:</span>
                            <span id="cart-total">$<?php echo number_format($cartTotal, 2); ?></span>
                        </div>
                        <a href="checkout.php" class="btn btn-primary btn-lg w-100 mb-3">Proceed to Checkout</a>
                        <a href="products.php" class="btn btn-outline-secondary w-100">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function updateQuantity(id, change) {
    const qtyElement = document.getElementById('qty-' + id);
    let qty = parseInt(qtyElement.textContent) + change;
    
    if (qty < 1) qty = 1;
    
    fetch('cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'update_qty=' + id + '&quantity=' + qty
    }).then(() => {
        qtyElement.textContent = qty;
        location.reload(); // Simple reload for total update
    });
}
</script>

<?php
// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove'])) {
        removeFromCart((int)$_POST['remove_id']);
        setFlashMessage('success', 'Item removed from cart!');
    } elseif (isset($_POST['update_qty'])) {
        updateCartQuantity((int)$_POST['update_qty'], (int)$_POST['quantity']);
    }
    header('Location: cart.php');
    exit;
}
?>