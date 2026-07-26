<?php
session_start();
require_once 'db_connect.php';

// Function to sanitize user input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Handle login request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'login') {
    $email = sanitize_input($_POST['email']);
    $password = sanitize_input($_POST['password']);
    $response = array('success' => false);
    
    // Validate input
    if (empty($email) || empty($password)) {
        $response['message'] = "Please fill in all fields";
        echo json_encode($response);
        exit;
    }
    
    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, email, password, profile_complete FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password (using password_verify for hashed passwords)
        if (password_verify($password, $user['password'])) {
            // Password is correct, create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['profile_complete'] = $user['profile_complete'];
            
            $response['success'] = true;
            $response['profile_complete'] = $user['profile_complete'];
            $response['message'] = "Login successful";
        } else {
            $response['message'] = "Invalid password";
        }
    } else {
        $response['message'] = "Email not found";
    }
    
    echo json_encode($response);
    exit;
}

// Handle forgot password request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'reset_password') {
    $email = sanitize_input($_POST['resetEmail']);
    $newPassword = sanitize_input($_POST['newPassword']);
    $response = array('success' => false);
    
    // Validate input
    if (empty($email) || empty($newPassword)) {
        $response['message'] = "Please fill in all fields";
        echo json_encode($response);
        exit;
    }
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Hash the new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password
        $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $updateStmt->bind_param("ss", $hashedPassword, $email);
        
        if ($updateStmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Password reset successful";
        } else {
            $response['message'] = "Error updating password";
        }
    } else {
        $response['message'] = "Email not found";
    }
    
    echo json_encode($response);
    exit;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get current user data
function getCurrentUser() {
    if (isLoggedIn()) {
        return array(
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'profile_complete' => $_SESSION['profile_complete']
        );
    }
    return null;
}

// Logout function
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    header("Location: login.html");
    exit;
}
?>