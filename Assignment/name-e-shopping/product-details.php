<?php $pageTitle = "Product Details"; include "includes/header.php"; ?>

<section class="page-header">
    <div class="container">
        <h1>Product Details</h1>
        <p>Smart Watch</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="product-detail">
            <div class="product-gallery">
                <div style="height:400px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:5rem;">⌚</div>
            </div>
            <div class="product-info">
                <h2>Smart Watch</h2>
                <p class="price-tag">$120.00</p>
                <p>Water-resistant smartwatch with health tracking.</p>
                <div class="product-meta">
                    <span class="meta-item">📍 New York, USA</span>
                    <span class="meta-item">📄 <a href="#">Download Warranty PDF</a></span>
                </div>
                <a href="customer-orders.php" class="btn btn-primary btn-lg">Order This Product</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--surface);">
    <div class="container">
        <h2 class="mb-3">Customer Comments</h2>
        <div class="card" style="padding: 2rem;">
            <form action="#" method="post">
                <div class="form-group">
                    <label>Comment on product quality</label>
                    <textarea name="comment" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Comment</button>
            </form>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>
