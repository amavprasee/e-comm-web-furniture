<?php
// order history page for logged in user
require '../backend/protectforlogin.php';
require '../backend/db.php';
include '../backend/header.php';

$user_id = current_user_id();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = :u ORDER BY created_at DESC');
$stmt->execute([':u' => $user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Order History</h2>

<?php if (!$orders): ?>
    <p>No orders placed yet by you, head on to the store!</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <section class="order-block">
            <h3>Order #<?php echo $order['id']; ?></h3>
            <p>Date: <?php echo htmlspecialchars($order['created_at']); ?></p>
            <p>
                Total amount: $<?php echo number_format($order['total'], 2); ?>
                (Tax: $<?php echo number_format($order['tax'], 2); ?>)
            </p>
            <p>Shipping to:<br><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>

            <?php
            // fetch the items for order
            $stmtItems = $pdo->prepare("
                SELECT oi.quantity, oi.price_each, p.name
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :o
            ");
            $stmtItems->execute([':o' => $order['id']]);
            $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <table class="product-table">
                <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo number_format($item['price_each'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php include '../backend/footer.php'; ?>
