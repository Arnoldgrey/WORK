<?php $pageTitle = "Admin Data Management"; $extraCss = "assets/css/dashboard.css"; include "includes/header.php"; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Admin Panel</h3>
            <p>Platform management</p>
        </div>
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php"><span class="nav-icon">📊</span> Dashboard</a>
            <a href="admin-manage-data.php" class="active"><span class="nav-icon">⚙️</span> Manage Data</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Data Management</h1>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3>Data Categories</h3>
            </div>
            <div class="panel-body">
                <ul style="list-style: disc; padding-left: 1.5rem; color: var(--text-muted);">
                    <li>Admin Data: site settings, categories, reports.</li>
                    <li>Seller Data: products, photos, documents, location.</li>
                    <li>Customer Data: orders, comments, downloads.</li>
                </ul>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3>Add New Product Category</h3>
            </div>
            <div class="panel-body">
                <form action="#" method="post">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="category_name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include "includes/footer.php"; ?>
