// CLIENT-SIDE VALIDATION

function validateSignupForm() {
    const form = document.getElementById('signup-form');
    const email = form.email.value.trim();
    const password = form.password.value.trim();
    const name = form.full_name.value.trim();

    let valid = true;

    // clear old errors
    clearErrors(form);

    if (!email.includes('@')) {
        setError('email-error', 'Please enter a valid email address.');
        valid = false;
    }

    if (password.length < 8) {
        setError('password-error', 'Password must be at least 8 characters long.');
        valid = false;
    }

    if (name === '') {
        setError('name-error', 'Cannot proceed, name is required.');
        valid = false;
    }

    return valid;
}

function validateLoginForm() {
    const form = document.getElementById('login-form');
    const email = form.email.value.trim();
    const password = form.password.value.trim();
    let valid = true;

    clearErrors(form);

    if (email === '') {
        setError('login-email-error', 'Email is required.');
        valid = false;
    }

    if (password === '') {
        setError('login-password-error', 'Password is required.');
        valid = false;
    }

    return valid;
}

function validateCheckoutForm() {
    const form = document.getElementById('checkout-form');
    let valid = true;
    clearErrors(form);

    // Address
    if (form.address.value.trim() === '') {
        setError('address-error', 'Shipping address is required.');
        valid = false;
    }

    // Card number
    const cardNum = form.card_number.value.trim().replace(/\D/g, '');
    if (cardNum.length < 12) {
        setError('card-error', 'Enter a valid card number.');
        valid = false;
    }

    // Expiry date
    const expiry = form.card_expiry.value.trim();
    const expiryPattern = /^(0[1-9]|1[0-2])\/\d{2}$/;
    if (!expiryPattern.test(expiry)) {
        setError('expiry-error', 'Use MM/YY format (e.g. 03/17).');
        valid = false;
    }

    // CVV entry
    const cvv = form.card_cvv.value.trim();
    if (!/^\d{3,4}$/.test(cvv)) {
        setError('cvv-error', 'CVV must be 3 or 4 digits ONLY.');
        valid = false;
    }

    return valid;
}

function validateContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return true;

    const emailInput = document.getElementById('contact-email');
    const messageInput = document.getElementById('contact-message');
    const emailError = document.getElementById('contact-email-error');
    const messageError = document.getElementById('contact-message-error');

    // Clear
    emailError.textContent = '';
    messageError.textContent = '';
    emailInput.classList.remove('input-error');
    messageInput.classList.remove('input-error');

    let valid = true;

    if (!emailInput.value.trim()) {
        emailError.textContent = 'Email is required.';
        emailInput.classList.add('input-error');
        valid = false;
    }

    if (!messageInput.value.trim()) {
        messageError.textContent = 'Please enter a message.';
        messageInput.classList.add('input-error');
        valid = false;
    }

    return valid;
}

function clearErrors(form) {
    const spans = form.querySelectorAll('.error-message');
    spans.forEach(s => s.textContent = '');
    const inputs = form.querySelectorAll('.input-error');
    inputs.forEach(i => i.classList.remove('input-error'));
}

function setError(id, message) {
    const span = document.getElementById(id);
    if (span) span.textContent = message;
}

function validateAccountNameForm() {
    const form = document.getElementById('account-name-form');
    if (!form) return true;

    clearErrors(form);

    const nameInput = form.full_name;
    const name = nameInput.value.trim();
    let valid = true;

    if (name === '') {
        setError('account-name-error', 'Name is required.');
        nameInput.classList.add('input-error');
        valid = false;
    }

    return valid;
}

function validateAccountPasswordForm() {
    const form = document.getElementById('account-password-form');
    if (!form) return true;

    clearErrors(form);

    const currentInput = form.current_password;
    const newInput = form.new_password;
    const confirmInput = form.confirm_password;

    const current = currentInput.value.trim();
    const newPass = newInput.value.trim();
    const confirm = confirmInput.value.trim();

    let valid = true;

    if (current === '') {
        setError('account-current-password-error', 'Current password is required.');
        currentInput.classList.add('input-error');
        valid = false;
    }

    if (newPass.length < 6) {
        setError('account-new-password-error', 'New password must be at least 6 characters.');
        newInput.classList.add('input-error');
        valid = false;
    }

    if (confirm === '') {
        setError('account-confirm-password-error', 'Please confirm the new password.');
        confirmInput.classList.add('input-error');
        valid = false;
    } else if (confirm !== newPass) {
        setError('account-confirm-password-error', 'Passwords do not match.');
        confirmInput.classList.add('input-error');
        valid = false;
    }

    return valid;
}

function validateAccountAddressForm() {
    const form = document.getElementById('account-address-form');
    if (!form) return true;

    clearErrors(form);

    const addressInput = form.address;
    const address = addressInput.value.trim();
    let valid = true;

    if (address === '') {
        setError('account-address-error', 'Address is required.');
        addressInput.classList.add('input-error');
        valid = false;
    }

    return valid;
}
