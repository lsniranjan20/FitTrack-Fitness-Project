<?php
require_once 'db_connect.php';

echo "<h1>User Profiles Database Test</h1>";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "<p>Database connection successful!</p>";
}

// Check if user_profiles table exists
$result = $conn->query("SHOW TABLES LIKE 'user_profiles'");
if ($result->num_rows > 0) {
    echo "<p>user_profiles table exists!</p>";
    
    // Show table structure
    echo "<h2>Table Structure:</h2>";
    $result = $conn->query("DESCRIBE user_profiles");
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $key => $value) {
            echo "<td>" . ($value === null ? "NULL" : htmlspecialchars($value)) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    
    // Show existing records
    echo "<h2>Existing Records:</h2>";
    $result = $conn->query("SELECT * FROM user_profiles");
    if ($result->num_rows > 0) {
        echo "<table border='1'><tr>";
        $fields = $result->fetch_fields();
        foreach ($fields as $field) {
            echo "<th>" . htmlspecialchars($field->name) . "</th>";
        }
        echo "</tr>";
        
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $key => $value) {
                echo "<td>" . ($value === null ? "NULL" : htmlspecialchars($value)) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No records found in user_profiles table.</p>";
    }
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
        primary_goal VARCHAR(50),
        weekly_target VARCHAR(50),
        workout_types VARCHAR(255),
        dietary_preferences VARCHAR(50),
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>user_profiles table created successfully!</p>";
    } else {
        echo "<p>Error creating user_profiles table: " . $conn->error . "</p>";
    }
}

$conn->close();
?>