<?php 
if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}
$id = (int)$_GET['id'];
include 'includes/config.php'; 
include 'includes/functions.php'; 
$product = getProduct($pdo, $id);
if (!$product) {
    header('Location: products.php');
    exit;
}
$page_title = $product['name'];
?>
<?php include 'includes/header.php'; ?>
    <div class="row g-4">
        <div class="col-lg-6">
<img src="<?php echo $product['image']; ?>" class="img-fluid rounded shadow" alt="<?php echo $product['name']; ?>" style="height:400px; object-fit:cover;">
        </div>
        <div class="col-lg-6">
            <h1><?php echo $product['name']; ?></h1>
            <p class="text-primary fw-bold fs-2">$<?php echo $product['price']; ?></p>
            <p><?php echo nl2br($product['description']); ?></p>
            <form method="post">
                <div class="row g-3 align-items-end">
                    <div class="col-auto">
                        <label>Quantity:</label>
                        <input type="number" name="qty" value="1" min="1" class="form-control w-auto" style="width:80px;">
                    </div>
                    <div class="col-auto">
                        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                        <button type="submit" name="add_to_cart" class="btn btn-success btn-lg">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </form>
            <a href="products.php" class="btn btn-secondary mt-3">Back to Products</a>
        </div>
    </div>
<?php include 'includes/footer.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    addToCart($_POST['product_id'], (int)($_POST['qty'] ?? 1));
    echo '<script>alert("Added to cart!"); window.location.href="cart.php";</script>';
}
?>
