<?php include 'php/header.php'; ?>

<main class="container">
    <div class="forgot-password-form">
        <h2>Forgot Password</h2>
        <form action="php/forgot_password.php" method="post">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <button type="submit">Send Reset Link</button>
            </div>
        </form>
    </div>
</main>

<?php include 'php/footer.php'; ?>