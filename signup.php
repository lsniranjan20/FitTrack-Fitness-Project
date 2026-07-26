<?php
// Start session & connect DB
session_start();
$host = "localhost";
$username = "root";
$password = "";
$database = "fit";

// Connect DB
$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// Handle form submission
$responseMessage = "";
$showEmailError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = htmlspecialchars(trim($_POST["name"] ?? ''));
    $email = htmlspecialchars(trim($_POST["email"] ?? ''));
    $password = htmlspecialchars(trim($_POST["password"] ?? ''));
    
    // Fitness profile data
    $fitnessLevel = htmlspecialchars(trim($_POST["fitnessLevel"] ?? ''));
    $primaryGoal = htmlspecialchars(trim($_POST["primaryGoal"] ?? ''));
    $weeklyTarget = htmlspecialchars(trim($_POST["weeklyTarget"] ?? ''));
    $workoutTypes = htmlspecialchars(trim($_POST["workoutTypes"] ?? ''));
    $diet = htmlspecialchars(trim($_POST["diet"] ?? ''));

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $responseMessage = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $responseMessage = "Invalid email format.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $showEmailError = true;
        } else {
            // Insert new user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $name, $email, $hashedPassword);

            if ($insert->execute()) {
                // Get the new user ID
                $userId = $conn->insert_id;
                
                // Insert fitness profile data if provided
                if (!empty($fitnessLevel)) {
                    $profileInsert = $conn->prepare("INSERT INTO user_profiles 
                        (user_id, fitness_level, primary_goal, weekly_target, workout_types, dietary_preferences) 
                        VALUES (?, ?, ?, ?, ?, ?)");
                    $profileInsert->bind_param("isssss", 
                        $userId, 
                        $fitnessLevel, 
                        $primaryGoal, 
                        $weeklyTarget, 
                        $workoutTypes, 
                        $diet
                    );
                    $profileInsert->execute();
                }
                
                echo "<script>alert('Registration successful! Redirecting to login...'); window.location.href = 'login.php';</script>";
                exit;
            } else {
                $responseMessage = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Signup - Fitness Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 flex items-center justify-center min-h-screen p-6">
  <div class="w-full max-w-md bg-gray-800 p-8 rounded-2xl shadow-lg">
    <h2 class="text-3xl font-bold mb-6 text-center text-blue-400">Create Your Account</h2>
    
    <?php if (!empty($responseMessage)): ?>
      <div class="mb-4 text-red-400 text-center font-medium">
        <?= $responseMessage ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <!-- Basic Account Information -->
      <div>
        <h3 class="text-xl font-medium mb-3 text-blue-300">Account Information</h3>
        <div class="space-y-4">
          <div>
            <label for="name" class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" id="name" required
                   class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
          </div>

          <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" id="email" required
                   class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <?php if ($showEmailError): ?>
              <p class="text-red-500 text-xs mt-1">Email already registered</p>
            <?php endif; ?>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" id="password" required minlength="6"
                   class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <p class="text-xs text-gray-400 mt-1">Minimum 6 characters</p>
          </div>
        </div>
      </div>

      <!-- Fitness Profile Information -->
      <div class="pt-4 border-t border-gray-700">
        <h3 class="text-xl font-medium mb-3 text-blue-300">Fitness Profile</h3>
        <p class="text-sm text-gray-400 mb-4">Help us personalize your fitness journey</p>
        
        <div class="space-y-4">
          <div>
            <label for="fitnessLevel" class="block text-sm font-medium mb-1">Fitness Level</label>
            <select name="fitnessLevel" id="fitnessLevel"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="" disabled selected>Select your fitness level</option>
              <option value="beginner">Beginner - New to fitness</option>
              <option value="intermediate">Intermediate - Exercise occasionally</option>
              <option value="advanced">Advanced - Regular exerciser</option>
              <option value="athlete">Athlete - Competitive/Professional</option>
            </select>
          </div>
          
          <div>
            <label for="primaryGoal" class="block text-sm font-medium mb-1">Primary Goal</label>
            <select name="primaryGoal" id="primaryGoal"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="" disabled selected>Select your primary goal</option>
              <option value="weight_loss">Weight Loss</option>
              <option value="muscle_gain">Muscle Gain</option>
              <option value="endurance">Improve Endurance</option>
              <option value="strength">Increase Strength</option>
              <option value="flexibility">Improve Flexibility</option>
              <option value="general">General Fitness</option>
            </select>
          </div>
          
          <div>
            <label for="weeklyTarget" class="block text-sm font-medium mb-1">Weekly Target</label>
            <select name="weeklyTarget" id="weeklyTarget"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="" disabled selected>How often do you plan to exercise?</option>
              <option value="1-2">1-2 days per week</option>
              <option value="3-4">3-4 days per week</option>
              <option value="5+">5+ days per week</option>
            </select>
          </div>
          
          <div>
            <label for="workoutTypes" class="block text-sm font-medium mb-1">Preferred Workout Types</label>
            <select name="workoutTypes" id="workoutTypes"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="" disabled selected>Select your preferred workout type</option>
              <option value="cardio">Cardio</option>
              <option value="strength">Strength Training</option>
              <option value="hiit">HIIT</option>
              <option value="yoga">Yoga/Pilates</option>
              <option value="sports">Sports</option>
              <option value="mixed">Mixed/Various</option>
            </select>
          </div>
          
          <div>
            <label for="diet" class="block text-sm font-medium mb-1">Dietary Preferences</label>
            <select name="diet" id="diet"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="" disabled selected>Select your dietary preference</option>
              <option value="no_preference">No Specific Diet</option>
              <option value="vegetarian">Vegetarian</option>
              <option value="vegan">Vegan</option>
              <option value="keto">Keto</option>
              <option value="paleo">Paleo</option>
              <option value="mediterranean">Mediterranean</option>
              <option value="low_carb">Low Carb</option>
            </select>
          </div>
        </div>
        
        <p class="text-xs text-gray-400 mt-3">You can update these preferences later in your profile settings.</p>
      </div>

      <button type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-200">
        Sign Up
      </button>
    </form>

    <p class="mt-6 text-sm text-center text-gray-400">
      Already have an account? 
      <a href="login.html" class="text-blue-400 hover:underline">Login here</a>
    </p>
  </div>
</body>
</html>
