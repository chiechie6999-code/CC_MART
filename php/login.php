<?php
session_start();
include 'database.php';

header('Content-Type: application/json');

$max_login_attempts = 3;
$lockout_time = [15, 30, 60]; // seconds

function validate($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$response = ['success' => false, 'message' => '', 'lockout' => false, 'remaining_time' => 0, 'show_forgot_password' => false];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = validate($_POST['username']);
    $password = $_POST['password'];

    if (!isset($_SESSION['login_attempts'][$username])) {
        $_SESSION['login_attempts'][$username] = 0;
    }

    if (isset($_SESSION['lockout_time'][$username]) && time() < $_SESSION['lockout_time'][$username]) {
        $response['lockout'] = true;
        $response['remaining_time'] = $_SESSION['lockout_time'][$username] - time();
        echo json_encode($response);
        exit();
    }

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            unset($_SESSION['login_attempts'][$username]);
            unset($_SESSION['lockout_time'][$username]);
            $_SESSION['username'] = $username;
            $response['success'] = true;
        } else {
             $_SESSION['login_attempts'][$username]++;
             handle_failed_login($username);
             $response['message'] = "Invalid password.";
             if ($_SESSION['login_attempts'][$username] >= 2) {
                 $response['show_forgot_password'] = true;
             }
        }
    } else {
        $response['message'] = "No user found with that username.";
    }

    $stmt->close();
    $conn->close();
}

function handle_failed_login($username) {
    global $max_login_attempts, $lockout_time, $response;
    $attempts = $_SESSION['login_attempts'][$username];

    if ($attempts >= $max_login_attempts) {
        $lockout_index = floor($attempts / $max_login_attempts) - 1;
        $lockout_duration = $lockout_time[$lockout_index] ?? end($lockout_time);
        $_SESSION['lockout_time'][$username] = time() + $lockout_duration;
        $response['lockout'] = true;
        $response['remaining_time'] = $lockout_duration;
    }
}

echo json_encode($response);
?>