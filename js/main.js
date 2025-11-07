document.addEventListener('DOMContentLoaded', function() {
    const birthdateInput = document.getElementById('birthdate');
    if (birthdateInput) {
        birthdateInput.addEventListener('change', function() {
            const birthdate = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birthdate.getFullYear();
            const m = today.getMonth() - birthdate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthdate.getDate())) {
                age--;
            }
            document.getElementById('age').value = age;
        });
    }

    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    }
});

function displayError(field, message) {
    const errorField = document.getElementById(field + "_error");
    errorField.innerText = message;
}

function clearError(field) {
    const errorField = document.getElementById(field + "_error");
    errorField.innerText = "";
}

function validateform() {
    let isValid = true;

    // Clear previous errors
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(msg => msg.innerText = '');

    // ID Number
    const idNumber = document.myform.id_number.value;
    if (!/^\d{4}-\d{4}$/.test(idNumber)) {
        displayError('id_number', 'ID Number must be in the format xxxx-xxxx');
        isValid = false;
    }

    // Names
    const nameFields = ['fname', 'mname', 'lname', 'suffix'];
    nameFields.forEach(field => {
        const value = document.myform[field].value;
        if (value) {
            if (!/^[A-Z][a-z]*$/.test(value)) {
                displayError(field, 'First letter must be capitalized, the rest lowercase.');
                isValid = false;
            }
            if (/[^a-zA-Z]/.test(value)) {
                displayError(field, 'No special characters or numbers allowed.');
                isValid = false;
            }
             if (/([a-zA-Z])\1\1/.test(value)) {
                displayError(field, 'Three consecutive identical letters are not allowed.');
                isValid = false;
            }
        }
    });

    // Email
    const email = document.myform.email.value;
    if (!/^\S+@\S+\.\S+$/.test(email)) {
        displayError('email', 'Invalid email format.');
        isValid = false;
    }

    // Age
    const age = document.myform.age.value;
    if (age < 18) {
        displayError('birthdate', 'You must be at least 18 years old.');
        isValid = false;
    }

    // Address
    const addressFields = ['purok_street', 'barangay', 'municipality_city', 'province', 'country', 'zip_code'];
    addressFields.forEach(field => {
        const value = document.myform[field].value;
        if (!value) {
            displayError(field, 'This field is required.');
            isValid = false;
        }
    });

    // Password
    const password = document.myform.password.value;
    const re_password = document.myform.re_password.value;
    if (password !== re_password) {
        displayError('re_password', 'Passwords do not match.');
        isValid = false;
    }

    // Auth Questions
    const authQuestions = ['auth_question_1', 'auth_question_2', 'auth_question_3'];
    authQuestions.forEach(field => {
        const value = document.myform[field].value;
        if (!value) {
            displayError(field, 'This field is required.');
            isValid = false;
        }
    });

    return isValid;
}

document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('keyup', function() {
            const password = this.value;
            let strength = 'Weak';
            if (password.length >= 8) {
                strength = 'Medium';
            }
            if (password.length >= 8 && /[A-Z]/.test(password) && /[a-z]/.test(password) && /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) {
                strength = 'Strong';
            }
            displayError('password', 'Password Strength: ' + strength);
        });
    }
});