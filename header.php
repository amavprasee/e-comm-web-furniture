<?php
// start session; login checks
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>A & R Furniture</title>

    <!-- main styles and the responsive layouts -->
    <link rel="stylesheet" href="/final_project/css/styles.css">
    <link rel="stylesheet" href="/final_project/css/forbig.css" media="screen and (min-width: 768px)">
    <link rel="stylesheet" href="/final_project/css/forsmall.css" media="screen and (max-width: 767px)">
</head>

<body>
<header class="site-header">
    <div class="logo">
        <a href="/final_project/frontend/index.php">A & R Furniture</a>
    </div>

    <!-- nav bar -->
    <nav class="main-nav">
        <a href="/final_project/frontend/shopscreen.php">Store</a>
        <a href="/final_project/frontend/about.php">About</a>
        <a href="/final_project/frontend/contact.php">Contact</a>
        <a href="/final_project/frontend/cart.php">Cart</a>

        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="/final_project/frontend/accountpage.php">My Account</a>
            <a href="/final_project/frontend/orders.php">Orders</a>
            <a href="/final_project/frontend/logout.php">Logout</a>
        <?php else: ?>
            <a href="/final_project/frontend/login.php">Login</a>
            <a href="/final_project/frontend/signuploginalt.php">Create Account</a>
        <?php endif; ?>
    </nav>
</header>

<!-- where main content is -->
<main class="main-content">
