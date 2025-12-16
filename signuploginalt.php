<?php
session_start();
require '../backend/db.php';

$errors = [
    'full_name'        => '',
    'email'            => '',
    'password'         => '',
    'confirm_password' => '',
    'general'          => ''
];

$old = [
    'full_name' => '',
    'email'     => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    $old['full_name'] = $full_name;
    $old['email']     = $email;

    // basic checks
    if ($full_name === '') {
        $errors['full_name'] = 'Please enter your full name.';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter your email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors['password'] = 'Please enter a password.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    }

    if ($confirm === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirm !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // field errors
    $hasFieldErrors = implode('', $errors) !== '';

    // check for duplicate email
    if (!$hasFieldErrors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :e');
        $stmt->execute([':e' => $email]);

        if ($stmt->fetch()) {
            $errors['email'] = 'An account with this email already exists.';
            $hasFieldErrors = true;
        }
    }

    if (!$hasFieldErrors) {
        $stmt = $pdo->prepare(
            'INSERT INTO users (email, password_hash, full_name)
             VALUES (:e, :p, :n)'
        );
        $stmt->execute([
            ':e' => $email,
            ':p' => password_hash($password, PASSWORD_DEFAULT),
            ':n' => $full_name
        ]);

        header('Location: login.php?registered=1');
        exit;
    } else {
        $errors['general'] = 'Please fix the errors highlighted below.';
    }
}

include '../backend/header.php';
?>

<h2>Create an Account</h2>

<script src="../js/validation.js"></script>

<?php if (!empty($errors['general'])): ?>
    <p class="error-message">
        <?php echo htmlspecialchars($errors['general']); ?>
    </p>
<?php endif; ?>

<form id="signup-form" method="post" onsubmit="return validateSignupForm();">

    <label for="email">
        Email:
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($old['email']); ?>"
            class="<?php echo !empty($errors['email']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="email-error"></span>
        <?php if (!empty($errors['email'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($errors['email']); ?>
            </span>
        <?php endif; ?>
    </label>

    <label for="full_name">
        Full Name:
        <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?php echo htmlspecialchars($old['full_name']); ?>"
            class="<?php echo !empty($errors['full_name']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="name-error"></span>
        <?php if (!empty($errors['full_name'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($errors['full_name']); ?>
            </span>
        <?php endif; ?>
    </label>

    <label for="password">
        Password:
        <input
            type="password"
            id="password"
            name="password"
            class="<?php echo !empty($errors['password']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="password-error"></span>
        <?php if (!empty($errors['password'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($errors['password']); ?>
            </span>
        <?php endif; ?>
    </label>

    <label for="confirm_password">
        Confirm Password:
        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            class="<?php echo !empty($errors['confirm_password']) ? 'input-error' : ''; ?>"
        >
        <span class="error-message" id="confirm-password-error"></span>
        <?php if (!empty($errors['confirm_password'])): ?>
            <span class="error-message">
                <?php echo htmlspecialchars($errors['confirm_password']); ?>
            </span>
        <?php endif; ?>
    </label>

    <button type="submit" class="btn-primary">Sign Up</button>
</form>

<?php include '../backend/footer.php'; ?>
