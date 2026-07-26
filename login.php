<?php
session_start();
$error = "";

// Database connection
$host = 'localhost';
$dbname = 'fit';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Login logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $inputPassword = $_POST['password'];

    // Query to fetch user
    $stmt = $conn->prepare("SELECT id, password, profile_complete FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($inputPassword, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['profile_complete'] = $user['profile_complete'];
            
            // Redirect based on profile completion status
            if ($user['profile_complete'] == 1) {
                header("Location: functionality.php");
            } else {
                header("Location: profile-setup.html");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 h-screen flex items-center justify-center">
    <div class="bg-gray-800 p-8 rounded-xl shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-400">Login</h2>

        <?php if ($error): ?>
            <div class="mb-4 text-red-500 text-sm text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label for="email" class="block text-gray-300 text-sm font-medium mb-2">Email Address</label>
                <input type="email" id="email" name="email"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100"
                       placeholder="Enter your email" required>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-gray-300 text-sm font-medium mb-2">Password</label>
                <input type="password" id="password" name="password"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100"
                       placeholder="Enter your password" required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-200">
                Log In
            </button>
        </form>

        <p class="text-center text-gray-400 text-sm mt-4">
            Don't have an account?
            <a href="signup.php" class="font-semibold text-blue-400 hover:underline">Sign Up</a>
        </p>
    </div>
</body>
</html>
