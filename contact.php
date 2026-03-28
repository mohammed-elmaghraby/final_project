<?php 
$page_title = 'Contact Us';
include 'includes/config.php'; 
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message_text = trim($_POST['message']);
    if (!empty($name) && !empty($email) && !empty($message_text)) {
        sendContact($name, $email, $message_text);
        $message = '<div class="alert alert-success">Thank you! Your message has been sent.</div>';
    } else {
        $message = '<div class="alert alert-danger">Please fill required fields.</div>';
    }
}
include 'includes/header.php'; 
?>
    <h1>Contact Us</h1>
    <?php echo $message ?? ''; ?>
    <div class="row g-5">
        <div class="col-lg-6">
            <h3>Get In Touch</h3>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Message *</label>
                    <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
        <div class="col-lg-6">
            <h3>Our Location</h3>
            <p><i class="fas fa-map-marker-alt text-primary"></i> Cairo, Egypt</p>
            <p><i class="fas fa-phone text-primary"></i> +20 123 456 789</p>
            <p><i class="fas fa-envelope text-primary"></i> info@estore.com</p>
            <div class="mt-4">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3093.5!2d31.2357!3d30.0444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDI2JzM1LjciTiAzMcKwMTQnOS4zIkU!5e0!3m2!1sen!2seg!4v1690000000000" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
<?php include 'includes/footer.php'; ?>
