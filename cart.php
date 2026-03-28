<?php 
$page_title = 'Shopping Cart';
include 'includes/config.php'; 
include 'includes/functions.php'; 
$cart_items = getCartItems($pdo);
$total = getCartTotal($pdo);
?>
<?php include 'includes/header.php'; ?>
    <?php if (empty($cart_items)): ?>
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
        <h2>Your cart is empty</h2>
        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
    </div>
    <?php else: ?>
    <h1>Shopping Cart</h1>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td>
                        <img src="<?php echo $item['image']; ?>" width="50" class="me-2 rounded" alt="<?php echo $item['name']; ?>">
                        <?php echo $item['name']; ?>
                    </td>
                    <td>$<?php echo $item['price']; ?></td>
                    <td>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                            <div class="input-group input-group-sm" style="width:120px;">
                                <button type="submit" name="update_qty" class="btn btn-outline-secondary">-</button>
                                <input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="0" class="form-control text-center">
                                <button type="submit" name="update_qty" class="btn btn-outline-secondary">+</button>
                            </div>
                        </form>
                    </td>
                    <td>$<?php echo number_format($item['price'] * $item['qty'], 2); ?></td>
                    <td>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" name="remove_item" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-dark">
                    <th colspan="3" class="text-end">Total:</th>
                    <th>$<?php echo number_format($total, 2); ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="d-grid d-md-flex gap-2 justify-content-md-end">
        <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
        <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </div>
    <?php endif; ?>
<?php include 'includes/footer.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['remove_item'])) {
        removeFromCart($_POST['product_id']);
    } elseif (isset($_POST['update_qty'])) {
        updateCart($_POST['product_id'], (int)$_POST['qty']);
    }
    header('Location: cart.php');
    exit;
}
?>
