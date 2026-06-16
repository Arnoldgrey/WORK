<?php $pageTitle = "Seller Dashboard"; $extraCss = "assets/css/dashboard.css"; include "includes/header.php"; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Seller Panel</h3>
            <p>Manage your store</p>
        </div>
        <nav class="sidebar-nav">
            <a href="seller-dashboard.php" class="active"><span class="nav-icon">📊</span> Dashboard</a>
            <a href="seller-upload.php"><span class="nav-icon">📤</span> Upload Product</a>
            <a href="seller-location.php"><span class="nav-icon">📍</span> Set Location</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Seller Dashboard</h1>
        </div>
        <p class="text-muted mb-3">Manage your products, files, and store location.</p>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Products</div>
                <div class="stat-value">12</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Orders</div>
                <div class="stat-value">48</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Revenue</div>
                <div class="stat-value">$2.4K</div>
            </div>
        </div>
        <div class="grid">
            <a href="seller-upload.php" class="btn btn-primary">Upload Product & Documents</a>
            <a href="seller-location.php" class="btn btn-outline">Set Location</a>
        </div>
    </main>
</div>

<?php include "includes/footer.php"; ?>
