<?php $pageTitle = "Products"; include "includes/header.php"; ?>

<section class="page-header">
    <div class="container">
        <h1>Available Products</h1>
        <p>Browse items from our trusted sellers</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="product-grid">
            <article class="card product-card">
                <div class="card-img" style="display:flex;align-items:center;justify-content:center;font-size:3rem;">⌚</div>
                <div class="card-body">
                    <h3>Smart Watch</h3>
                    <p class="price">$120.00</p>
                    <p class="location">📍 Seller: Alex Store</p>
                    <div class="card-actions">
                        <a href="product-details.php" class="btn btn-sm btn-primary">View Product</a>
                    </div>
                </div>
            </article>
            <article class="card product-card">
                <div class="card-img" style="display:flex;align-items:center;justify-content:center;font-size:3rem;">🎧</div>
                <div class="card-body">
                    <h3>Wireless Earbuds</h3>
                    <p class="price">$65.00</p>
                    <p class="location">📍 Seller: City Gadgets</p>
                    <div class="card-actions">
                        <a href="product-details.php" class="btn btn-sm btn-primary">View Product</a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>
