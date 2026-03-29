<?php 
$pageTitle = "Contact Us";
require_once 'includes/header.php'; 

$messageSent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($message) || strlen($message) < 10) $errors[] = 'Message must be at least 10 characters';
    
    if (empty($errors)) {
        // Simulate sending email (in real app, use mail() or PHPMailer)
        $messageSent = true;
        setFlashMessage('success', 'Thank you for your message! We will get back to you within 24 hours.');
    } else {
        $error = implode('<br>', $errors);
    }
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="display-5 fw-bold mb-5 text-center">
                <i class="fas fa-envelope text-primary me-3"></i>Contact Us
            </h1>
        </div>
    </div>

    <?php if ($messageSent): ?>
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle fa-3x mb-3 d-block text-success"></i>
                    <h4>Thank you for contacting us!</h4>
                    <p class="mb-0">Your message has been sent successfully. Our team will respond within 24 hours.</p>
                </div>
                <div class="text-center">
                    <a href="index.php" class="btn btn-primary">Back to Home</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-5">
                    <!-- Contact Form -->
                    <div class="col-lg-7">
                        <div class="card shadow-lg">
                            <div class="card-body p-5">
                                <?php if ($error): ?>
                                    <div class="alert alert-danger mb-4"><?php echo $error; ?></div>
                                <?php endif; ?>
                                
                                <form method="POST" novalidate>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold">Subject</label>
                                            <input type="text" class="form-control" name="subject" placeholder="e.g. Product inquiry, Support, etc.">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="message" rows="6" placeholder="Tell us how we can help you..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                                <i class="fas fa-paper-plane me-2"></i>Send Message
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-lg-5">
                        <div class="card shadow-lg h-100">
                            <div class="card-header bg-primary text-white text-center py-4">
                                <i class="fas fa-headset fa-3x mb-3"></i>
                                <h4 class="mb-0 fw-bold">Get in Touch</h4>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-phone me-2 text-primary"></i>Phone</h6>
                                    <p class="mb-0">+1 (555) 123-4567<br>
                                    <small class="text-muted">Mon-Fri 9AM-6PM EST</small></p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-envelope me-2 text-primary"></i>Email</h6>
                                    <p class="mb-0">support@laptopstore.com<br>
                                    <small class="text-muted">Response within 24 hours</small></p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Address</h6>
                                    <p class="mb-0">123 Tech Street<br>Silicon Valley, CA 94043</p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-clock me-2 text-primary"></i>Business Hours</h6>
                                    <p class="mb-0">
                                        Mon-Fri: 9:00 - 18:00<br>
                                        Sat-Sun: 10:00 - 16:00
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>