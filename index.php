<?php 
$page_title = 'Home';
include 'includes/config.php'; 
include 'includes/functions.php'; 

$featured = array_slice(getProducts($pdo), 0, 6);
$categories = $pdo->query("SELECT DISTINCT category FROM products")->fetchAll(PDO::FETCH_COLUMN);
?>
<?php include 'includes/header.php'; ?>

<section class="hero bg-primary text-white py-5 mb-5 rounded">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-6 d-flex flex-column justify-content-center align-items-center text-center">
              <h1 class="display-4 fw-bold text-nowrap">Welcome to E-Store</h1>
                <p class="lead">Discover amazing products at unbeatable prices. Shop now!</p>
                <a href="products.php" class="btn btn-light btn-lg mt-3">Shop Now</a>
            </div>
        </div>
    </div>
</section>

<section class="featured">
    <div class="row mb-4">
        <div class="col text-center">
            <h2>Featured Products</h2>
        </div>
    </div>
    <div class="row g-4">
        <?php foreach ($featured as $product): ?>
        <div class="col-md-3">
            <div class="card h-100 shadow">
                <img src="<?php echo $product['image']; ?>" class="card-img-top" style="height:200px; object-fit:cover;" alt="<?php echo $product['name']; ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                    <p class="card-text"><?php echo substr($product['description'], 0, 100); ?>...</p>
                    <p class="text-primary fw-bold fs-4">$<?php echo $product['price']; ?></p>
                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-primary mt-auto">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
        <a href="products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>