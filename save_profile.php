<?php
session_start();
require_once 'db_connect.php';

// For debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Get user ID from session
$userId = $_SESSION['user_id'];

// Get JSON data from request
$jsonData = file_get_contents('php://input');
$profileData = json_decode($jsonData, true);

// Validate required fields
$requiredFields = ['age', 'gender', 'height', 'weight', 'fitnessLevel'];
foreach ($requiredFields as $field) {
    if (!isset($profileData[$field]) || empty($profileData[$field])) {
        echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
        exit;
    }
}

// Sanitize and prepare data
$age = filter_var($profileData['age'], FILTER_VALIDATE_INT);
$gender = htmlspecialchars($profileData['gender']);
$height = filter_var($profileData['height'], FILTER_VALIDATE_FLOAT);
$weight = filter_var($profileData['weight'], FILTER_VALIDATE_FLOAT);
$fitnessLevel = htmlspecialchars($profileData['fitnessLevel']);
$injuries = isset($profileData['injuries']) ? htmlspecialchars($profileData['injuries']) : '';

// Check if user profile already exists
$checkStmt = $conn->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
$checkStmt->bind_param("i", $userId);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    // Update existing profile with basic fields only
    $stmt = $conn->prepare("UPDATE user_profiles SET 
        age = ?, 
        gender = ?, 
        height = ?, 
        weight = ?, 
        fitness_level = ?, 
        injuries = ?
        WHERE user_id = ?");
    
    $stmt->bind_param("issdssi", 
        $age, 
        $gender, 
        $height, 
        $weight, 
        $fitnessLevel, 
        $injuries,
        $userId
    );
} else {
    // Insert new profile with basic fields only
    $stmt = $conn->prepare("INSERT INTO user_profiles 
        (user_id, age, gender, height, weight, fitness_level, injuries) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("issdsss", 
        $userId, 
        $age, 
        $gender, 
        $height, 
        $weight, 
        $fitnessLevel, 
        $injuries
    );
}

// Execute query
if ($stmt->execute()) {
    // Update user's profile_complete status
    $updateUserStmt = $conn->prepare("UPDATE users SET profile_complete = 1 WHERE id = ?");
    $updateUserStmt->bind_param("i", $userId);
    $updateUserStmt->execute();
    
    // Update session
    $_SESSION['profile_complete'] = 1;
    
    echo json_encode(['success' => true, 'message' => 'Profile saved successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}

// Close connections
$stmt->close();
$checkStmt->close();
$conn->close();
?>




