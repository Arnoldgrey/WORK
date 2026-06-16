<?php $pageTitle = "Customer Dashboard"; $extraCss = "assets/css/dashboard.css"; include "includes/header.php"; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Customer Panel</h3>
            <p>Your shopping hub</p>
        </div>
        <nav class="sidebar-nav">
            <a href="customer-dashboard.php" class="active"><span class="nav-icon">📊</span> Dashboard</a>
            <a href="products.php"><span class="nav-icon">🛍️</span> Browse Products</a>
            <a href="customer-orders.php"><span class="nav-icon">📦</span> My Orders</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Customer Dashboard</h1>
        </div>
        <p class="text-muted mb-3">Browse products, order, download files, and give feedback on quality.</p>
        <div class="grid">
            <a href="products.php" class="btn btn-primary">Browse Products</a>
            <a href="customer-orders.php" class="btn btn-outline">My Orders</a>
        </div>
    </main>
</div>

<?php include "includes/footer.php"; ?>
