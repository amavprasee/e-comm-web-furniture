<?php
// only logged in users should have access
require '../backend/protectforlogin.php';
require '../backend/db.php';

$user_id = current_user_id();

// load current user's info
$stmt = $pdo->prepare('SELECT email, full_name, address, password_hash FROM users WHERE id = :id');
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    // clause for back to login
    header('Location: login.php');
    exit;
}

// separate errors for sections
$nameErrors = ['full_name' => '', 'general' => ''];
$passErrors = ['current' => '', 'new' => '', 'confirm' => '', 'general' => ''];
$addrErrors = ['address' => '', 'general' => ''];

$nameSuccess = '';
$passSuccess = '';
$addrSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // update name
    if ($action === 'update_name') {
        $full_name = trim($_POST['full_name'] ?? '');

        if ($full_name === '') {
            $nameErrors['full_name'] = 'Name is required.';
            $nameErrors['general']   = 'Please fix the highlighted field.';
        } else {
            $stmt = $pdo->prepare('UPDATE users SET full_name = :n WHERE id = :id');
            $stmt->execute([':n' => $full_name, ':id' => $user_id]);
            $nameSuccess       = 'Name updated successfully.';
            $user['full_name'] = $full_name;
        }
    }

    // change password
    if ($action === 'update_password') {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($current === '') {
            $passErrors['current'] = 'Current password is required.';
        }
        if ($new === '') {
            $passErrors['new'] = 'New password is required.';
        } elseif (strlen($new) < 6) {
            $passErrors['new'] = 'New password must be at least 6 characters.';
        }
        if ($confirm === '') {
            $passErrors['confirm'] = 'Please confirm the new password.';
        } elseif ($confirm !== $new) {
            $passErrors['confirm'] = 'Passwords do not match.';
        }

        if ($passErrors['current'] === '' && $passErrors['new'] === '' && $passErrors['confirm'] === '') {
            if (!password_verify($current, $user['password_hash'])) {
                $passErrors['general'] = 'Current password is incorrect.';
            } else {
                $stmt = $pdo->prepare('UPDATE users SET password_hash = :p WHERE id = :id');
                $stmt->execute([
                    ':p' => password_hash($new, PASSWORD_DEFAULT),
                    ':id' => $user_id
                ]);
                $passSuccess = 'Password updated successfully.';
            }
        } else {
            $passErrors['general'] = 'Please fix the highlighted fields.';
        }
    }

    // update address
    if ($action === 'update_address') {
        $address = trim($_POST['address'] ?? '');

        if ($address === '') {
            $addrErrors['address'] = 'Address is required.';
            $addrErrors['general'] = 'Please fix the highlighted field.';
        } else {
            $stmt = $pdo->prepare('UPDATE users SET address = :a WHERE id = :id');
            $stmt->execute([':a' => $address, ':id' => $user_id]);
            $addrSuccess     = 'Address updated successfully.';
            $user['address'] = $address;
        }
    }
}

include '../backend/header.php';
?>

<!-- include validation -->
<script src="../js/validation.js"></script>

<h2>My Account</h2>
<p>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</p>
<p>Email: <?php echo htmlspecialchars($user['email']); ?></p>

<h3>Update Name</h3>

<?php if ($nameSuccess): ?>
    <p><?php echo htmlspecialchars($nameSuccess); ?></p>
<?php endif; ?>
<?php if (!empty($nameErrors['general'])): ?>
    <p class="error-message"><?php echo htmlspecialchars($nameErrors['general']); ?></p>
<?php endif; ?>

<form id="account-name-form" method="post" onsubmit="return validateAccountNameForm();">
    <input type="hidden" name="action" value="update_name">
    <label for="account-full-name">
        Full Name:
        <input
            type="text"
            id="account-full-name"
            name="full_name"
            value="<?php echo htmlspecialchars($user['full_name']); ?>"
            class="<?php echo !empty($nameErrors['full_name']) ? 'input-error' : ''; ?>"
        >
        <!-- client-side error -->
        <span class="error-message" id="account-name-error"></span>

        <?php if (!empty($nameErrors['full_name'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($nameErrors['full_name']); ?>
            </span>
        <?php endif; ?>
    </label>
    <button type="submit" class="btn-secondary">Update Name</button>
</form>

<h3>Change Password</h3>

<?php if ($passSuccess): ?>
    <p><?php echo htmlspecialchars($passSuccess); ?></p>
<?php endif; ?>
<?php if (!empty($passErrors['general'])): ?>
    <p class="error-message"><?php echo htmlspecialchars($passErrors['general']); ?></p>
<?php endif; ?>

<form id="account-password-form" method="post" onsubmit="return validateAccountPasswordForm();">
    <input type="hidden" name="action" value="update_password">

    <label for="current_password">
        Current Password:
        <input
            type="password"
            id="current_password"
            name="current_password"
            class="<?php echo !empty($passErrors['current']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="account-current-password-error"></span>
        <?php if (!empty($passErrors['current'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($passErrors['current']); ?>
            </span>
        <?php endif; ?>
    </label>

    <label for="new_password">
        New Password:
        <input
            type="password"
            id="new_password"
            name="new_password"
            class="<?php echo !empty($passErrors['new']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="account-new-password-error"></span>
        <?php if (!empty($passErrors['new'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($passErrors['new']); ?>
            </span>
        <?php endif; ?>
    </label>

    <label for="confirm_password">
        Confirm New Password:
        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            class="<?php echo !empty($passErrors['confirm']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="account-confirm-password-error"></span>
        <?php if (!empty($passErrors['confirm'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($passErrors['confirm']); ?>
            </span>
        <?php endif; ?>
    </label>

    <button type="submit" class="btn-secondary">Update Password</button>
</form>

<h3>Update Address</h3>

<?php if ($addrSuccess): ?>
    <p><?php echo htmlspecialchars($addrSuccess); ?></p>
<?php endif; ?>
<?php if (!empty($addrErrors['general'])): ?>
    <p class="error-message"><?php echo htmlspecialchars($addrErrors['general']); ?></p>
<?php endif; ?>

<form id="account-address-form" method="post" onsubmit="return validateAccountAddressForm();">
    <input type="hidden" name="action" value="update_address">
    <label for="account-address">
        Address:
        <textarea
            id="account-address"
            name="address"
            class="<?php echo !empty($addrErrors['address']) ? 'input-error' : ''; ?>"
        ><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>

        <span class="error-message" id="account-address-error"></span>

        <?php if (!empty($addrErrors['address'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($addrErrors['address']); ?>
            </span>
        <?php endif; ?>
    </label>
    <button type="submit" class="btn-secondary">Update Address</button>
</form>

<?php include '../backend/footer.php'; ?>
