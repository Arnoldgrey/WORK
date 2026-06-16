<?php $pageTitle = "Home"; include "includes/header.php"; ?>

<section class="hero">
    <div class="container hero-content">
        <div class="hero-text">
            <h1>Shop Smarter, Sell Easier</h1>
            <p>Welcome to Our Online shopping platform — a user-friendly marketplace where sellers showcase products with photos and documents, and customers order, download, and review with confidence.</p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-lg btn-accent">Browse Products</a>
                <a href="register.php" class="btn btn-lg btn-outline">Become a Seller</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="hero-card">
                <h3>Trusted by Thousands</h3>
                <div class="stat-grid">
                    <div class="stat"><strong>2,500+</strong><span>Products</span></div>
                    <div class="stat"><strong>800+</strong><span>Sellers</span></div>
                    <div class="stat"><strong>15K+</strong><span>Customers</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>How It Works</h2>
            <p>Simple steps for sellers and customers alike</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🏪</div>
                <h3>For Sellers</h3>
                <p>Login, upload product photos and documents, and set your store location for local buyers.</p>
                <a href="seller-dashboard.php" class="btn btn-sm btn-outline mt-2">Seller Dashboard</a>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛍️</div>
                <h3>For Customers</h3>
                <p>Browse products, place orders, download digital files, and share quality reviews.</p>
                <a href="products.php" class="btn btn-sm btn-outline mt-2">Start Shopping</a>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚙️</div>
                <h3>For Admins</h3>
                <p>Manage users, monitor listings, and keep the marketplace safe and organized.</p>
                <a href="admin-dashboard.php" class="btn btn-sm btn-outline mt-2">Admin Panel</a>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📍</div>
                <h3>Location-Based</h3>
                <p>Find products near you. Sellers set their location so you can shop locally.</p>
            </div>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>
