<?php 
$pageTitle = "About Us";
require_once 'includes/header.php'; 
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-4 fw-bold mb-5">
                <i class="fas fa-info-circle text-primary me-3"></i>About LaptopStore
            </h1>
            
            <div class="row g-5 mb-5">
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-laptop-code fa-4x text-primary mb-4"></i>
                        <h4 class="fw-bold mb-3">Premium Quality</h4>
                        <p class="lead">We only sell top-tier laptops from leading brands. Every product undergoes rigorous quality checks.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-shipping-fast fa-4x text-primary mb-4"></i>
                        <h4 class="fw-bold mb-3">Fast & Free Shipping</h4>
                        <p class="lead">Free shipping on all orders. Most orders ship within 24 hours and arrive in 2-5 business days.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-headset fa-4x text-primary mb-4"></i>
                        <h4 class="fw-bold mb-3">24/7 Support</h4>
                        <p class="lead">Our expert support team is available around the clock to help you find the perfect laptop.</p>
                    </div>
                </div>
            </div>

            <div class="row g-5">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&h=400&fit=crop" 
                         alt="Our Store" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-4">Our Story</h3>
                    <p class="lead mb-4">
                        Founded in 2020, LaptopStore has grown to become one of the leading online retailers of premium laptops. 
                        Our mission is simple: connect customers with the perfect laptop for their needs while providing exceptional service.
                    </p>
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="h1 fw-bold text-primary">10K+</div>
                            <div class="text-muted">Happy Customers</div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="h1 fw-bold text-primary">500+</div>
                            <div class="text-muted">Laptops Sold</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>