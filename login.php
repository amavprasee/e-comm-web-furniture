<?php
session_start();
require '../backend/db.php';

$email = '';
$password = '';

$errors = [
    'email'    => '',
    'password' => '',
    'general'  => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // field checks 
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    // goes to db after checks passed
    if ($errors['email'] === '' && $errors['password'] === '') {
        $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = :e');
        $stmt->execute([':e' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];

            // send back to login
            $redirect = $_GET['redirect'] ?? 'accountpage.php';
            header('Location: ' . $redirect);
            exit;
        } else {
            $errors['general'] = 'Invalid email or password.';
        }
    } else {
        $errors['general'] = 'Please fix the highlighted fields.';
    }
}

include '../backend/header.php';
?>

<h2>Login</h2>

<script src="../js/validation.js"></script>

<?php if (isset($_GET['registered'])): ?>
    <p>Your account was created. Please log in to your account to access more.</p>
<?php endif; ?>

<?php if (!empty($errors['general'])): ?>
    <p class="error-message">
        <?php echo htmlspecialchars($errors['general']); ?>
    </p>
<?php endif; ?>

<form id="login-form" method="post" onsubmit="return validateLoginForm();">
    <label for="login-email">
        Email:
        <input
            type="email"
            id="login-email"
            name="email"
            value="<?php echo htmlspecialchars($email); ?>"
            class="<?php echo !empty($errors['email']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="login-email-error"></span>
        <?php if (!empty($errors['email'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($errors['email']); ?>
            </span>
        <?php endif; ?>
    </label>

    <label for="login-password">
        Password:
        <input
            type="password"
            id="login-password"
            name="password"
            class="<?php echo !empty($errors['password']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="login-password-error"></span>
        <?php if (!empty($errors['password'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($errors['password']); ?>
            </span>
        <?php endif; ?>
    </label>

    <button type="submit" class="btn-primary">Login</button>
</form>

<?php include '../backend/footer.php'; ?>
