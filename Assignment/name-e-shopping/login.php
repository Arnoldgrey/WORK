<?php $pageTitle = "Login"; include "includes/header.php"; ?>

<section class="auth-page">
    <div class="auth-card">
        <h2>User Login</h2>
        <p class="subtitle">Sign in to your account</p>
        <form action="#" method="post">
            <div class="form-group">
                <label>User Type</label>
                <select name="role" class="form-control" required>
                    <option value="">Select role</option>
                    <option value="seller">Seller</option>
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        </form>
        <p class="auth-footer">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</section>

<?php include "includes/footer.php"; ?>
