<?php $pageTitle = "Seller Upload"; $extraCss = "assets/css/dashboard.css"; include "includes/header.php"; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Seller Panel</h3>
            <p>Manage your store</p>
        </div>
        <nav class="sidebar-nav">
            <a href="seller-dashboard.php"><span class="nav-icon">📊</span> Dashboard</a>
            <a href="seller-upload.php" class="active"><span class="nav-icon">📤</span> Upload Product</a>
            <a href="seller-location.php"><span class="nav-icon">📍</span> Set Location</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Upload Product</h1>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form action="#" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Product Photo</label>
                        <input type="file" name="product_photo" accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label>Other Related Document (optional)</label>
                        <input type="file" name="product_doc" accept=".pdf,.doc,.docx">
                    </div>
                    <div class="form-group">
                        <label>Price (USD)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include "includes/footer.php"; ?>
