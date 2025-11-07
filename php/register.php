<?php
include 'database.php';

function validate($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // Validate and sanitize inputs
    $id_number = validate($_POST['id_number']);
    if (!preg_match("/^\d{4}-\d{4}$/", $id_number)) {
        $errors['id_number'] = "ID Number must be in the format xxxx-xxxx.";
    }

    $fname = validate($_POST['fname']);
    if (!preg_match("/^[A-Z][a-z]*$/", $fname)) {
        $errors['fname'] = "First letter must be capitalized, the rest lowercase.";
    }
    if (preg_match("/([a-zA-Z])\\1\\1/", $fname)) {
        $errors['fname'] = "Three consecutive identical letters are not allowed.";
    }

    $lname = validate($_POST['lname']);
    if (!preg_match("/^[A-Z][a-z]*$/", $lname)) {
        $errors['lname'] = "Last name must have the first letter capitalized.";
    }

    $email = validate($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    $birthdate = $_POST['birthdate'];
    $age = date_diff(date_create($birthdate), date_create('now'))->y;
    if ($age < 18) {
        $errors['birthdate'] = "You must be at least 18 years old.";
    }

    $password = $_POST['password'];
    $re_password = $_POST['re_password'];
    if ($password !== $re_password) {
        $errors['re_password'] = "Passwords do not match.";
    }

    if (preg_match("/\s\s/", $_POST['fname']) || preg_match("/\s\s/", $_POST['mname']) || preg_match("/\s\s/", $_POST['lname'])) {
        $errors['name'] = "Double spaces are not allowed in names.";
    }


    if (!empty($errors)) {
        // Redirect back to registration form with errors
        $error_query = http_build_query(['errors' => $errors]);
        header("Location: ../register.php?$error_query");
        exit();
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (id_number, fname, mname, lname, suffix, email, birthdate, purok_street, barangay, municipality_city, province, country, zip_code, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssssssss", $id_number, $fname, validate($_POST['mname']), $lname, validate($_POST['suffix']), $email, $birthdate, validate($_POST['purok_street']), validate($_POST['barangay']), validate($_POST['municipality_city']), validate($_POST['province']), validate($_POST['country']), validate($_POST['zip_code']), validate($_POST['username']), $password_hash);

    if ($stmt->execute()) {
        $user_id = $conn->insert_id;

        $sql_auth = "INSERT INTO auth_questions (user_id, question, answer_hash) VALUES (?, ?, ?)";
        $stmt_auth = $conn->prepare($sql_auth);

        $auth_q1 = "Who is your best friend in Elementary?";
        $auth_a1_hash = password_hash(validate($_POST['auth_question_1']), PASSWORD_DEFAULT);
        $stmt_auth->bind_param("iss", $user_id, $auth_q1, $auth_a1_hash);
        $stmt_auth->execute();

        $auth_q2 = "What is the name of your favorite pet?";
        $auth_a2_hash = password_hash(validate($_POST['auth_question_2']), PASSWORD_DEFAULT);
        $stmt_auth->bind_param("iss", $user_id, $auth_q2, $auth_a2_hash);
        $stmt_auth->execute();

        $auth_q3 = "Who is your favorite teacher in high school?";
        $auth_a3_hash = password_hash(validate($_POST['auth_question_3']), PASSWORD_DEFAULT);
        $stmt_auth->bind_param("iss", $user_id, $auth_q3, $auth_a3_hash);
        $stmt_auth->execute();

        header("Location: ../login.php?registration=success");
    } else {
        // Handle potential duplicate entries
        if ($conn->errno == 1062) {
             $errors['username'] = "Username, email, or ID number already exists.";
             $error_query = http_build_query(['errors' => $errors]);
             header("Location: ../register.php?$error_query");
        } else {
            error_log("Error: " . $conn->error);
            header("Location: ../register.php?error=dberror");
        }
    }

    $stmt->close();
    $conn->close();
}
?>