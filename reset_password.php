<?php include 'php/header.php'; ?>

<main class="container">
    <div class="reset-password-form">
        <h2>Reset Password</h2>
        <form action="php/reset_password.php" method="post">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="re_password">Re-enter New Password</label>
                <input type="password" id="re_password" name="re_password" required>
            </div>
            <div class="form-group">
                <button type="submit">Reset Password</button>
            </div>
        </form>
    </div>
</main>

<?php include 'php/footer.php'; ?>