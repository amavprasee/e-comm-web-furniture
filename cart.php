<?php
include '../backend/header.php';
include '../backend/db.php';

// makes use of cookie
if (!isset($_COOKIE['cart_session'])) {
    $session_id = bin2hex(random_bytes(16));
    setcookie('cart_session', $session_id, time() + 86400 * 7, "/");
} else {
    $session_id = $_COOKIE['cart_session'];
}

// add / remove / update 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action     = $_POST['action'] ?? '';
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity   = max(1, (int)($_POST['quantity'] ?? 1));

    if ($action === 'add' && $product_id > 0) {
        // check for product in cart
        $stmt = $pdo->prepare(
            'SELECT id, quantity FROM cart_items WHERE session_id = :s AND product_id = :p'
        );
        $stmt->execute([':s' => $session_id, ':p' => $product_id]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $stmt = $pdo->prepare('UPDATE cart_items SET quantity = quantity + :q WHERE id = :id');
            $stmt->execute([':q' => $quantity, ':id' => $existing['id']]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO cart_items (session_id, product_id, quantity) VALUES (:s, :p, :q)'
            );
            $stmt->execute([':s' => $session_id, ':p' => $product_id, ':q' => $quantity]);
        }
    }

    if ($action === 'remove' && $product_id > 0) {
        $stmt = $pdo->prepare(
            'DELETE FROM cart_items WHERE session_id = :s AND product_id = :p'
        );
        $stmt->execute([':s' => $session_id, ':p' => $product_id]);
    }

    if ($action === 'update' && $product_id > 0) {
        $stmt = $pdo->prepare(
            'UPDATE cart_items SET quantity = :q WHERE session_id = :s AND product_id = :p'
        );
        $stmt->execute([':q' => $quantity, ':s' => $session_id, ':p' => $product_id]);
    }
}

// retrieve all
$stmt = $pdo->prepare("
    SELECT ci.product_id, ci.quantity, p.name, p.price
    FROM cart_items ci
    JOIN products p ON ci.product_id = p.id
    WHERE ci.session_id = :s
");
$stmt->execute([':s' => $session_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// subtotal / tax / total
$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax   = $subtotal * 0.12; // simple 12% mock tax
$total = $subtotal + $tax;
?>

<h2>Your Cart</h2>

<?php if (!$items): ?>
    <p>Your cart is empty. Take a look at the store!</p>
<?php else: ?>
    <table class="product-table">
        <thead>
        <tr>
            <th>Item</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Line Total</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                        <input type="number" name="quantity"
                               value="<?php echo $item['quantity']; ?>" min="1"
                               onchange="autoSubmitOnChange(this)">
                        <input type="hidden" name="action" value="update">
                    </form>
                </td>
                <td>$<?php echo number_format($item['price'], 2); ?></td>
                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                        <button type="submit" name="action" value="remove">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p>Subtotal: $<?php echo number_format($subtotal, 2); ?></p>
    <p>Tax: $<?php echo number_format($tax, 2); ?></p>
    <p><strong>Total: $<?php echo number_format($total, 2); ?></strong></p>

    <p><a href="checkoutscreen.php" class="btn-primary">Proceed to the Payment</a></p>
<?php endif; ?>

<script src="../js/cart.js"></script>

<?php include '../backend/footer.php'; ?>
