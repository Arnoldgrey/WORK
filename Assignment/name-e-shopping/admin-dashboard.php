<?php $pageTitle = "Admin Dashboard"; $extraCss = "assets/css/dashboard.css"; include "includes/header.php"; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Admin Panel</h3>
            <p>Platform management</p>
        </div>
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php" class="active"><span class="nav-icon">📊</span> Dashboard</a>
            <a href="admin-manage-data.php"><span class="nav-icon">⚙️</span> Manage Data</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
        </div>
        <p class="text-muted mb-3">Manage system data entered by Admin, Sellers, and Customers.</p>
        <a href="admin-manage-data.php" class="btn btn-primary">Open Data Management</a>
    </main>
</div>

<?php include "includes/footer.php"; ?>
