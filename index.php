<?php 
$pageTitle = "Home";
require_once 'includes/header.php'; 
$products = getProducts();
$featuredProducts = array_slice($products, 0, 4);
?>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Premium Laptops</h1>
                <p class="lead mb-4">Discover the best laptops for work, gaming, and creativity. High performance meets stunning design.</p>
                <a href="products.php" class="btn btn-light btn-lg px-5 py-3">Shop Now</a>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&h=400&fit=crop" alt="Laptop" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col text-center">
                <h2 class="display-5 fw-bold">Featured Products</h2>
                <p class="lead text-muted">Our top picks for you</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top product-img" alt="<?php echo $product['name']; ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text fw-bold text-primary fs-4">$<?php echo number_format($product['price'], 2); ?></p>
                            <div class="mt-auto">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary w-100 mb-2">View Details</a>
                                <a href="?add=<?php echo $product['id']; ?>" class="btn btn-primary w-100 btn-add-cart">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-outline-primary btn-lg px-5">View All Products</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
// Handle add to cart
if (isset($_GET['add'])) {
    $product = getProductById((int)$_GET['add']);
    if ($product) {
        addToCart($product['id']);
        setFlashMessage('success', 'Product added to cart!');
        // Redirect to avoid resubmission
        header('Location: index.php');
        exit;
    }
}
?>