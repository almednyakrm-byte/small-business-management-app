<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array('status' => 'logged_in', 'user_id' => $user_id, 'username' => $username);
    echo json_encode($response);
    exit;
}

// Check if the user is attempting to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is attempting to register
    if ($action == 'register') {
        // Check if all required fields are present
        if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])) {
            $response = array('status' => 'error', 'message' => 'Please fill in all fields');
            echo json_encode($response);
            exit;
        }

        // Sanitize and validate user input
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are already taken
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {
            $response = array('status' => 'error', 'message' => 'Username or email already taken');
            echo json_encode($response);
            exit;
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert the new user into the database
        $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();

        // Log the user in
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $response = array('status' => 'logged_in', 'user_id' => $user['id'], 'username' => $user['username']);
            echo json_encode($response);
            exit;
        } else {
            $response = array('status' => 'error', 'message' => 'Invalid username or password');
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is attempting to login
    elseif ($action == 'login') {
        // Check if all required fields are present
        if (!isset($_POST['username']) || !isset($_POST['password'])) {
            $response = array('status' => 'error', 'message' => 'Please fill in all fields');
            echo json_encode($response);
            exit;
        }

        // Sanitize and validate user input
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and password are valid
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $response = array('status' => 'logged_in', 'user_id' => $user['id'], 'username' => $user['username']);
                echo json_encode($response);
                exit;
            } else {
                $response = array('status' => 'error', 'message' => 'Invalid username or password');
                echo json_encode($response);
                exit;
            }
        } else {
            $response = array('status' => 'error', 'message' => 'Invalid username or password');
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is attempting to logout
    elseif ($action == 'logout') {
        // Destroy the session
        session_destroy();
        $response = array('status' => 'logged_out');
        echo json_encode($response);
        exit;
    }
}
?>