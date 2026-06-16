<?php $pageTitle = "Customer Orders"; include "includes/header.php"; ?>

<section class="page-header">
    <div class="container">
        <h1>Place an Order</h1>
        <p>Complete your purchase below</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width: 600px;">
        <div class="card" style="padding: 2rem;">
            <form action="#" method="post">
                <div class="form-group">
                    <label>Product</label>
                    <select name="product_id" class="form-control" required>
                        <option value="">Select product</option>
                        <option value="1">Smart Watch</option>
                        <option value="2">Wireless Earbuds</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                </div>
                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea name="delivery_address" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Order</button>
            </form>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>
