<?php 
$page_title = 'Products';
include 'includes/config.php'; 
include 'includes/functions.php'; 
$products = getProducts($pdo);
?>
<?php include 'includes/header.php'; ?>

    </div>
    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
        addToCart($_POST['product_id']);
        echo '<div class="alert alert-success">   product aded to cart!</div>';
    } ?>
   
    <ul class="nav nav-tabs mb-4 justify-content-center" id="category-tabs">
        <li class="nav-item">
            <a class="nav-link active" href="#" data-category="">All Products</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-category="Electronics">Electronics</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-category="Clothing">Clothing</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-category="Shoes">Shoes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-category="Books">Books</a>
        </li>
    </ul>
    
    <div class="row g-4" id="products-container">
        <?php foreach ($products as $product): ?>
        <div class="col-lg-3 col-md-6 product-item" data-category="<?php echo $product['category']; ?>" style="display: block;">
            <div class="card h-100 shadow">
<img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height:200px; object-fit:cover;">
                <div class="card-body">
                    <span class="badge bg-info mb-2"><?php echo $product['category']; ?></span>
                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                    <p class="card-text"><?php echo substr($product['description'], 0, 80); ?>...</p>
                    <p class="text-primary fw-bold fs-4 mb-3">$<?php echo $product['price']; ?></p>
                    <div class="d-grid gap-2">
                        <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
                        <form method="post" class="mt-2">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-success">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('#category-tabs .nav-link');
        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                const category = this.dataset.category;
                const products = document.querySelectorAll('.product-item');
                products.forEach(product => {
                    if (category === '' || product.dataset.category === category) {
                        product.style.display = 'block';
                    } else {
                        product.style.display = 'none';
                    }
                });
            });
        });
    });
    </script>
<?php include 'includes/footer.php'; ?>
