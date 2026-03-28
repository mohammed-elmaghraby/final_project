<?php 
$page_title = 'Checkout';
include 'includes/config.php'; 
include 'includes/functions.php'; 
$cart_items = getCartItems($pdo);
$total = getCartTotal($pdo);
if (empty($cart_items) || $total == 0) {
    header('Location: cart.php');
    exit;
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    if (!empty($name) && !empty($email) && !empty($address)) {
        $order_id = processOrder($pdo, $name, $email, $address, $total);
        $message = '<div class="alert alert-success">Order #' . $order_id . ' placed successfully! Thank you for shopping with us.</div>';
    } else {
        $message = '<div class="alert alert-danger">Please fill all fields.</div>';
    }
}
?>
<?php include 'includes/header.php'; ?>
    <h1>Checkout</h1>
    <?php echo $message ?? ''; ?>
    <form method="post">
        <div class="row">
            <div class="col-md-8">
                <h3>Billing Details</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address *</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <h3>Order Summary</h3>
                <ul class="list-group list-group-flush">
                    <?php foreach ($cart_items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?php echo $item['name']; ?> x<?php echo $item['qty']; ?></span>
                        <span>$<?php echo number_format($item['price'] * $item['qty'], 2); ?></span>
                    </li>
                    <?php endforeach; ?>
                    <li class="list-group-item fw-bold">
                        <span>Total:</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </li>
                </ul>
                <button type="submit" class="btn btn-success w-100 mt-3">Place Order</button>
            </div>
        </div>
    </form>
    <a href="cart.php" class="btn btn-secondary mt-3">Back to Cart</a>
<?php include 'includes/footer.php'; ?>
