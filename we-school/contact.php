<?php
// contact.php - Contact Us Page
require_once 'includes/config.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email';
    } else {
        // In production, send email here
        // mail($to, $subject, $message, $headers);
        $success = true;
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 mb-4">
            <h2 class="mb-4">Contact Us</h2>
            <p class="lead">We'd love to hear from you!</p>
            
            <div class="mb-4">
                <h5><i class="bi bi-geo-alt-fill text-primary me-2"></i>Address</h5>
                <p>123 Coffee Street, Downtown<br>Dubai, UAE</p>
            </div>
            
            <div class="mb-4">
                <h5><i class="bi bi-telephone-fill text-primary me-2"></i>Phone</h5>
                <p>+971 50 123 4567</p>
            </div>
            
            <div class="mb-4">
                <h5><i class="bi bi-envelope-fill text-primary me-2"></i>Email</h5>
                <p>hello@blackcoffee.com</p>
            </div>
            
            <div class="mb-4">
                <h5><i class="bi bi-clock-fill text-primary me-2"></i>Working Hours</h5>
                <p>Sunday - Thursday: 7:00 AM - 11:00 PM<br>
                   Friday - Saturday: 8:00 AM - 12:00 AM</p>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>Thank you! Your message has been sent successfully.
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-coffee w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>