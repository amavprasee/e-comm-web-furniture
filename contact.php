<?php
// simple contact form with basic validation

$errors = [
    'email'   => '',
    'message' => '',
    'general' => ''
];

$success = false;
$email   = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($message === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message should be at least 10 characters long.';
    }

    if ($errors['email'] === '' && $errors['message'] === '') {
        // success
        $success = true;
    } else {
        $errors['general'] = 'Please fix the highlighted fields.';
    }
}

include '../backend/header.php';
?>

<h2>Contact Us</h2>
<p>
    Need to reach customer service for order-related questions or ask about a specific piece?
    Send us a message below.
</p>

<script src="../js/validation.js"></script>

<?php if ($success): ?>
    <p>Thank you for your message! We will get back to you soon.</p>
<?php else: ?>

    <?php if (!empty($errors['general'])): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($errors['general']); ?>
        </p>
    <?php endif; ?>

    <form id="contact-form" method="post" onsubmit="return validateContactForm();">
        <label for="contact-email">
            Your Email:
            <input
                type="email"
                id="contact-email"
                name="email"
                value="<?php echo htmlspecialchars($email); ?>"
                class="<?php echo !empty($errors['email']) ? 'input-error' : ''; ?>"
            >
            <span class="error-message" id="contact-email-error"></span>
            <?php if (!empty($errors['email'])): ?>
                <span class="error-message">
                    <?php echo htmlspecialchars($errors['email']); ?>
                </span>
            <?php endif; ?>
        </label>

        <label for="contact-message">
            Message:
            <textarea
                id="contact-message"
                name="message"
                class="<?php echo !empty($errors['message']) ? 'input-error' : ''; ?>"
            ><?php echo htmlspecialchars($message); ?></textarea>
            <span class="error-message" id="contact-message-error"></span>
            <?php if (!empty($errors['message'])): ?>
                <span class="error-message">
                    <?php echo htmlspecialchars($errors['message']); ?>
                </span>
            <?php endif; ?>
        </label>

        <button type="submit" class="btn-secondary">Shoot!</button>
    </form>
<?php endif; ?>

<?php include '../backend/footer.php'; ?>
