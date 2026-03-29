<?php 
$pageTitle = "Products";
require_once 'includes/header.php'; 

$products = getProducts();
$search = sanitizeInput($_GET['search'] ?? '');
$minPrice = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 5000;

if ($search) {
    $products = searchProducts($search);
} elseif ($minPrice || $maxPrice) {
    $products = filterProductsByPrice($minPrice, $maxPrice);
}
?>

<div class="container my-5">
    <div class="row mb-5">
        <div class="col">
            <h1 class="display-5 fw-bold mb-3">All Laptops</h1>
            <p class="lead">Find the perfect laptop for your needs</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-section mb-5">
        <div class="row">
            <div class="col-lg-9">
                <form method="GET" class="row g-3">
                    <div class="col-md-5">
                        <input type="search" class="form-control" name="search" placeholder="Search by name or description..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <input type="number" class="form-control" name="min_price" placeholder="Min Price" value="<?php echo $minPrice ?: ''; ?>" min="0">
                    </div>
                    <div class="col-md-3">
                        <input type="number" class="form-control" name="max_price" placeholder="Max Price" value="<?php echo $maxPrice ?: ''; ?>" min="0">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100 h-100">Filter</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-3 text-end">
                <a href="products.php" class="btn btn-outline-secondary">Clear Filters</a>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-3x text-muted mb-4"></i>
            <h3>No products found</h3>
            <p class="text-muted">Try adjusting your search or filter criteria</p>
            <a href="products.php" class="btn btn-primary">Browse All Products</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card product-card h-100">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top product-img" alt="<?php echo $product['name']; ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text text-muted"><?php echo substr($product['description'], 0, 100); ?>...</p>
                            <p class="card-text fw-bold text-primary fs-4 mb-3">$<?php echo number_format($product['price'], 2); ?></p>
                            <div class="mt-auto">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                                <a href="?add=<?php echo $product['id']; ?>" class="btn btn-primary w-100 btn-add-cart">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

<?php
// Handle add to cart
if (isset($_GET['add'])) {
    $product = getProductById((int)$_GET['add']);
    if ($product && $product['stock'] > 0) {
        addToCart($product['id']);
        setFlashMessage('success', $product['name'] . ' added to cart!');
        header('Location: products.php?' . http_build_query($_GET));
        exit;
    }
}
?>