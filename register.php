<?php include 'php/header.php'; ?>

<main class="container">
    <div class="registration-form">
        <h2>Registration Form</h2>
        <form action="php/register.php" method="post" name="myform" onsubmit="return validateform()">
            <div class="form-section">
                <h3>Personal Information</h3>
                <div class="row">
                    <div class="form-group">
                        <label for="id_number">ID Number*</label>
                        <input type="text" id="id_number" name="id_number" placeholder="xxxx-xxxx" required>
                        <div class="error-message" id="id_number_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="fname">First Name*</label>
                        <input type="text" id="fname" name="fname" required>
                        <div class="error-message" id="fname_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="mname">Middle Name</label>
                        <input type="text" id="mname" name="mname">
                        <div class="error-message" id="mname_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="lname">Last Name*</label>
                        <input type="text" id="lname" name="lname" required>
                        <div class="error-message" id="lname_error"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <label for="suffix">Suffix</label>
                        <input type="text" id="suffix" name="suffix">
                        <div class="error-message" id="suffix_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email*</label>
                        <input type="email" id="email" name="email" required>
                        <div class="error-message" id="email_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="birthdate">Birthdate*</label>
                        <input type="date" id="birthdate" name="birthdate" required>
                        <div class="error-message" id="birthdate_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="text" id="age" name="age" readonly>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Address Information*</h3>
                <div class="row">
                    <div class="form-group">
                        <label for="purok_street">Purok/Street*</label>
                        <input type="text" id="purok_street" name="purok_street" required>
                         <div class="error-message" id="purok_street_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="barangay">Barangay*</label>
                        <input type="text" id="barangay" name="barangay" required>
                         <div class="error-message" id="barangay_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="municipality_city">Municipal/City*</label>
                        <input type="text" id="municipality_city" name="municipality_city" required>
                         <div class="error-message" id="municipality_city_error"></div>
                    </div>
                     <div class="form-group">
                        <label for="province">Province*</label>
                        <input type="text" id="province" name="province" required>
                         <div class="error-message" id="province_error"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <label for="country">Country*</label>
                        <input type="text" id="country" name="country" required>
                         <div class="error-message" id="country_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="zip_code">Zip Code*</label>
                        <input type="text" id="zip_code" name="zip_code" required>
                         <div class="error-message" id="zip_code_error"></div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Account & Authentication</h3>
                 <div class="row">
                    <div class="form-group">
                        <label for="username">Username*</label>
                        <input type="text" id="username" name="username" required>
                        <div class="error-message" id="username_error"></div>
                    </div>
                    <div class="form-group password-group">
                        <label for="password">Password*</label>
                        <input type="password" id="password" name="password" required>
                        <i class="far fa-eye" id="togglePassword"></i>
                        <div class="error-message" id="password_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="re_password">Re-enter Password*</label>
                        <input type="password" id="re_password" name="re_password" required>
                        <div class="error-message" id="re_password_error"></div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Authentication Questions</h3>
                <div class="row">
                    <div class="form-group">
                        <label for="auth_question_1">Who is your best friend in Elementary?*</label>
                        <input type="password" id="auth_question_1" name="auth_question_1" required>
                         <div class="error-message" id="auth_question_1_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="auth_question_2">What is the name of your favorite pet?*</label>
                        <input type="password" id="auth_question_2" name="auth_question_2" required>
                         <div class="error-message" id="auth_question_2_error"></div>
                    </div>
                    <div class="form-group">
                        <label for="auth_question_3">Who is your favorite teacher in high school?*</label>
                        <input type="password" id="auth_question_3" name="auth_question_3" required>
                        <div class="error-message" id="auth_question_3_error"></div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button type="submit">Register</button>
            </div>
        </form>
    </div>
</main>

<?php include 'php/footer.php'; ?>