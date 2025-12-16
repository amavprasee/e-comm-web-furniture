<?php
require '../backend/protectforlogin.php';
require '../backend/db.php';
include '../backend/header.php';

$user_id = current_user_id();

// cookie session
if (!isset($_COOKIE['cart_session'])) {
    echo "<p>Your cart is empty.</p>";
    include '../backend/footer.php';
    exit;
}
$session_id = $_COOKIE['cart_session'];

$errors = [
    'address'     => '',
    'card_number' => '',
    'expiry'      => '',
    'cvv'         => '',
    'general'     => ''
];
$success = false;

$address      = '';
$card_input   = '';
$expiry_input = '';
$cvv_input    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address      = trim($_POST['address'] ?? '');
    $card_input   = $_POST['card_number'] ?? '';
    $card_number  = preg_replace('/\D/', '', $card_input);
    $expiry_input = trim($_POST['card_expiry'] ?? '');
    $cvv_input    = trim($_POST['card_cvv'] ?? '');

    if ($address === '') {
        $errors['address'] = "Address is required.";
    }
    if ($card_number === '' || strlen($card_number) < 12) {
        $errors['card_number'] = "Enter a valid card number.";
    }

    if ($expiry_input === '') {
        $errors['expiry'] = "Expiry date is required.";
    } elseif (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiry_input)) {
        $errors['expiry'] = "Use MM/YY format (e.g. 05/28).";
    }

    if ($cvv_input === '') {
        $errors['cvv'] = "CVV is required.";
    } elseif (!preg_match('/^\d{3,4}$/', $cvv_input)) {
        $errors['cvv'] = "CVV must be 3 or 4 digits.";
    }

    // load cart items again
    $stmt = $pdo->prepare("
        SELECT ci.product_id, ci.quantity, p.name, p.price
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.id
        WHERE ci.session_id = :s
    ");
    $stmt->execute([':s' => $session_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$items) {
        $errors['general'] = "Your cart is empty.";
    }

    // clause to process order
    if (empty(array_filter($errors))) {
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $tax   = $subtotal * 0.08;
        $total = $subtotal + $tax;

        $pdo->beginTransaction();

        // save info to orders
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, total, tax, shipping_address, card_last4, card_expiry, card_cvv)
            VALUES (:u, :t, :tx, :addr, :c4, :exp, :cvv)
        ");
        $stmt->execute([
            ':u'   => $user_id,
            ':t'   => $total,
            ':tx'  => $tax,
            ':addr'=> $address,
            ':c4'  => substr($card_number, -4),
            ':exp' => $expiry_input,
            ':cvv' => $cvv_input
        ]);
        $order_id = $pdo->lastInsertId();

        // save info to order_items
        $stmtItem = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price_each)
            VALUES (:o, :p, :q, :pe)
        ");
        foreach ($items as $item) {
            $stmtItem->execute([
                ':o'  => $order_id,
                ':p'  => $item['product_id'],
                ':q'  => $item['quantity'],
                ':pe' => $item['price']
            ]);
        }

        // option to save address
        if (!empty($_POST['save_address'])) {
            $stmt = $pdo->prepare("
                UPDATE users
                SET address = :addr
                WHERE id = :id
            ");
            $stmt->execute([
                ':addr' => $address,
                ':id'   => $user_id
            ]);
        }

        // clear cart
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE session_id = :s");
        $stmt->execute([':s' => $session_id]);

        $pdo->commit();
        $success = true;
    } else {
        if (empty($errors['general'])) {
            $errors['general'] = "Please fix the highlighted fields.";
        }
    }
}
?>

<h2>Checkout</h2>

<script src="../js/validation.js"></script>

<?php if (!empty($errors['general'])): ?>
    <p class="error-message">
        <?php echo htmlspecialchars($errors['general']); ?>
    </p>
<?php endif; ?>

<?php if ($success): ?>
    <p>Your order has been placed! You can see it in your placed orders now.</p>
<?php else: ?>
    <form id="checkout-form" method="post" onsubmit="return validateCheckoutForm();">

        <label for="address">
            Shipping Address:
            <textarea
                id="address"
                name="address"
                class="<?php echo !empty($errors['address']) ? 'input-error' : ''; ?>"
            ><?php echo htmlspecialchars($address); ?></textarea>
            <span class="error-message" id="address-error"></span>
            <?php if (!empty($errors['address'])): ?>
                <span class="error-message">
                    <?php echo htmlspecialchars($errors['address']); ?>
                </span>
            <?php endif; ?>
        </label>

        <label class="checkbox-label">
            <input type="checkbox" name="save_address" value="1"
                <?php echo isset($_POST['save_address']) ? 'checked' : ''; ?>>
            Save this as my default address
        </label>

        <label for="card_number">
            Credit Card:
            <input
                type="text"
                id="card_number"
                name="card_number"
                value="<?php echo htmlspecialchars($card_input); ?>"
                class="<?php echo !empty($errors['card_number']) ? 'input-error' : ''; ?>"
            >
            <span class="error-message" id="card-error"></span>
            <?php if (!empty($errors['card_number'])): ?>
                <span class="error-message">
                    <?php echo htmlspecialchars($errors['card_number']); ?>
                </span>
            <?php endif; ?>
        </label>

        <label for="card_expiry">
            Expiry (MM/YY):
            <input
                type="text"
                id="card_expiry"
                name="card_expiry"
                value="<?php echo htmlspecialchars($expiry_input); ?>"
                class="<?php echo !empty($errors['expiry']) ? 'input-error' : ''; ?>"
            >
            <span class="error-message" id="expiry-error"></span>
            <?php if (!empty($errors['expiry'])): ?>
                 <span class="error-message">
                    <?php echo htmlspecialchars($errors['expiry']); ?>
                 </span>
            <?php endif; ?>
        </label>

        <label for="card_cvv">
            CVV:
            <input
                type="text"
                id="card_cvv"
                name="card_cvv"
                value="<?php echo htmlspecialchars($cvv_input); ?>"
                class="<?php echo !empty($errors['cvv']) ? 'input-error' : ''; ?>"
            >
            <span class="error-message" id="cvv-error"></span>
            <?php if (!empty($errors['cvv'])): ?>
                <span class="error-message">
                    <?php echo htmlspecialchars($errors['cvv']); ?>
                </span>
            <?php endif; ?>
        </label>

        <button type="submit" class="btn-primary">Place Order</button>
    </form>
<?php endif; ?>

<?php include '../backend/footer.php'; ?>
