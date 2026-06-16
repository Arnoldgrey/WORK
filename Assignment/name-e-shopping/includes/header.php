<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? "Name E-Shopping";
$extraCss = $extraCss ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if ($extraCss): ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($extraCss); ?>">
    <?php endif; ?>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="index.php" class="logo">
                <span class="logo-icon">N</span>
                Name E-Shopping
            </a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="products.php">Products</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
                <a href="seller-dashboard.php">Seller</a>
                <a href="customer-dashboard.php">Customer</a>
                <a href="admin-dashboard.php">Admin</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
            </nav>
            <div class="nav-actions">
                <a href="login.php" class="btn btn-sm btn-primary">Login</a>
                <button class="menu-toggle" aria-label="Toggle menu" type="button">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>
