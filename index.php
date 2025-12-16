<?php include '../backend/header.php'; ?>
<?php include '../backend/db.php'; ?>

<?php
// load featured products
$stmt = $pdo->prepare('SELECT * FROM products WHERE is_featured = 1 LIMIT 10');
$stmt->execute();
$featured = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero">
    <div class="hero-text">
        <h1>Bring comfort and convenience to the place you call home.</h1>
        <p>Furniture priced affordably and locally-sourced.</p>
        <a class="btn-primary" href="shopscreen.php">Shop Now</a>
    </div>
</section>

<section class="categories">
    <h2>Shop by Room</h2>
    <div class="category-grid">
        <a class="category-card" href="shopscreen.php?category=Living Room">
            <h3>Living Room</h3>
            <p>Sofas, entertainment units &amp; more.</p>
        </a>
        <a class="category-card" href="shopscreen.php?category=Bedroom">
            <h3>Bedroom</h3>
            <p>Beds, dressers &amp; nightstands.</p>
        </a>
        <a class="category-card" href="shopscreen.php?category=Dining Room">
            <h3>Dining Room</h3>
            <p>Hosting essentials and decor.</p>
        </a>
        <a class="category-card" href="shopscreen.php?category=Home Office">
            <h3>Home Office</h3>
            <p>Desks, chairs &amp; workstations.</p>
        </a>
        <a class="category-card" href="shopscreen.php?category=Kids Room">
            <h3>Kids Room</h3>
            <p>Bedroom essentials for kids.</p>
        </a>
        <a class="category-card" href="shopscreen.php?category=Bathroom">
            <h3>Bathroom</h3>
            <p>Shower accessories &amp; bathroom systems</p>
        </a>
        <a class="category-card" href="shopscreen.php?category=Kitchen">
            <h3>Kitchen</h3>
            <p>Cabinets, countertops &amp; appliances.</p>
        </a>
    </div>
</section>

<section class="featured-products">
    <h2>Featured Pieces</h2>
    <div class="product-grid">
        <?php foreach ($featured as $product): ?>
            <article class="product-card">
                <img src="/final_project/images/furniture/<?php echo htmlspecialchars($product['image']); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                <p><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                <form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" name="action" value="add" class="btn-secondary">
                        Add to Cart
                    </button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include '../backend/footer.php'; ?>
