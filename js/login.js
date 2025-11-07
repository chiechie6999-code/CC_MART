document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    }

    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');
    const loginAttemptsMsg = document.getElementById('login-attempts-msg');

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('php/login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'index.php?login=success';
                    history.pushState(null, null, location.href);
                    window.onpopstate = function () {
                        history.go(1);
                    };
                } else {
                    if (data.lockout) {
                        loginBtn.disabled = true;
                        forgotPasswordLink.style.display = 'block';
                        let countdown = data.remaining_time;
                        loginAttemptsMsg.innerText = `You are locked out for ${countdown} seconds.`;
                        const interval = setInterval(() => {
                            countdown--;
                            loginAttemptsMsg.innerText = `You are locked out for ${countdown} seconds.`;
                            if (countdown <= 0) {
                                clearInterval(interval);
                                loginBtn.disabled = false;
                                loginAttemptsMsg.innerText = '';
                            }
                        }, 1000);
                    } else {
                        loginAttemptsMsg.innerText = data.message;
                        if (data.show_forgot_password) {
                            forgotPasswordLink.style.display = 'block';
                        }
                    }
                }
            });
        });
    }
});