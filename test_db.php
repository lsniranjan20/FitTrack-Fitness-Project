<?php
require_once 'db_connect.php';

echo "<h1>Database Connection Test</h1>";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "<p>Database connection successful!</p>";
}

// Check if user_profiles table exists
$result = $conn->query("SHOW TABLES LIKE 'user_profiles'");
if ($result->num_rows > 0) {
    echo "<p>user_profiles table exists!</p>";
    
    // Check table structure
    $result = $conn->query("DESCRIBE user_profiles");
    echo "<h2>user_profiles Table Structure:</h2>";
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>user_profiles table does not exist!</p>";
    
    // Create the table
    echo "<p>Attempting to create user_profiles table...</p>";
    $sql = "CREATE TABLE user_profiles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        age INT,
        gender VARCHAR(20),
        height FLOAT,
        weight FLOAT,
        fitness_level VARCHAR(50),
        injuries TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>user_profiles table created successfully!</p>";
    } else {
        echo "<p>Error creating user_profiles table: " . $conn->error . "</p>";
    }
}

// Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "<p>users table exists!</p>";
    
    // Check if profile_complete column exists in users table
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_complete'");
    if ($result->num_rows > 0) {
        echo "<p>profile_complete column exists in users table!</p>";
    } else {
        echo "<p>profile_complete column does not exist in users table!</p>";
        
        // Add the column
        echo "<p>Attempting to add profile_complete column to users table...</p>";
        $sql = "ALTER TABLE users ADD COLUMN profile_complete BOOLEAN DEFAULT FALSE";
        
        if ($conn->query($sql) === TRUE) {
            echo "<p>profile_complete column added successfully!</p>";
        } else {
            echo "<p>Error adding profile_complete column: " . $conn->error . "</p>";
        }
    }
} else {
    echo "<p>users table does not exist!</p>";
}

$conn->close();
?>