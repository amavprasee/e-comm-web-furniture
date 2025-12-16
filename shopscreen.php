<?php include '../backend/header.php'; ?>
<?php include '../backend/db.php'; ?>

<?php
// filter by room category
$category = $_GET['category'] ?? null;

if ($category) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE category = :category');
    $stmt->execute(['category' => $category]);
} else {
    $stmt = $pdo->prepare('SELECT * FROM products');
    $stmt->execute();
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="shop-header">
    <h1><?php echo $category ? htmlspecialchars($category) : 'All Furniture'; ?></h1>
    <form class="shop-filter" method="get">
        <label>
            Filter by room category:
            <select name="category" onchange="this.form.submit()">
                <option value="">All</option>
                <option value="Living Room">Living Room</option>
                <option value="Bedroom">Bedroom</option>
                <option value="Dining Room">Dining Room</option>
                <option value="Home Office">Home Office</option>
                <option value="Kids Room">Kids Room</option>
                <option value="Bathroom">Bathroom</option>
                <option value="Kitchen">Kitchen</option>
            </select>
        </label>
    </form>
</section>

<section class="product-list">
    <table class="product-table">
        <thead>
        <tr>
            <th>Item</th>
            <th>Description</th>
            <th>Price</th>
            <th>Add to cart</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <strong><?php echo htmlspecialchars($p['name']); ?></strong><br>
                    <small><?php echo htmlspecialchars($p['category']); ?></small>
                </td>
                <td><?php echo htmlspecialchars(substr($p['description'], 0, 60)); ?>...</td>
                <td>$<?php echo number_format($p['price'], 2); ?></td>
                <td>
                    <form action="cart.php" method="post">
                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                        <input type="number" name="quantity" value="1" min="1">
                        <button type="submit" name="action" value="add">Add to Cart</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include '../backend/footer.php'; ?>
