<?php $pageTitle = "Seller Location"; $extraCss = "assets/css/dashboard.css"; include "includes/header.php"; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Seller Panel</h3>
            <p>Manage your store</p>
        </div>
        <nav class="sidebar-nav">
            <a href="seller-dashboard.php"><span class="nav-icon">📊</span> Dashboard</a>
            <a href="seller-upload.php"><span class="nav-icon">📤</span> Upload Product</a>
            <a href="seller-location.php" class="active"><span class="nav-icon">📍</span> Set Location</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Set Store Location</h1>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form action="#" method="post">
                    <div class="form-group">
                        <label>Country</label>
                        <input type="text" name="country" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Location</button>
                </form>
            </div>
        </div>
        <div class="location-map mt-3">Map preview will appear here</div>
    </main>
</div>

<?php include "includes/footer.php"; ?>
