<?php include 'php/header.php'; ?>

<main class="container">
    <div class="login-form">
        <h2>Login</h2>
        <form action="php/login.php" method="post" id="loginForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
                <div class="error-message" id="username_error"></div>
            </div>
            <div class="form-group password-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <i class="far fa-eye" id="togglePassword"></i>
                <div class="error-message" id="password_error"></div>
            </div>
            <div class="form-group">
                <button type="submit" id="loginBtn">Login</button>
            </div>
            <div id="login-attempts-msg"></div>
            <a href="forgot_password.php" id="forgotPasswordLink" style="display: none;">Forgot Password? Reset Here</a>
        </form>
    </div>
</main>

<?php include 'php/footer.php'; ?>