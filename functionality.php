<?php
// Include the database connection
include 'db_connect.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch user profile data
$profileData = null;
$stmt = $conn->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $profileData = $result->fetch_assoc();
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gamified Fitness Dashboard</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary: #4f46e5;
      --secondary: #10b981;
      --accent: #f59e0b;
      --dark: #1f2937;
      --light: #f3f4f6;
    }
    
    body {
      background-color: var(--light);
      font-family: 'Inter', sans-serif;
    }
    
    .sidebar {
      min-height: calc(100vh - 4rem);
      transition: all 0.3s ease;
    }
    
    .progress-bar {
      transition: width 0.6s ease;
    }
    
    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .nav-item.active {
      background: linear-gradient(90deg, rgba(79, 70, 229, 0.1) 0%, rgba(79, 70, 229, 0) 100%);
      border-left: 4px solid var(--primary);
    }
    
    .badge {
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    @media (max-width: 768px) {
      .sidebar {
        position: fixed;
        z-index: 100;
        left: -100%;
      }
      
      .sidebar.active {
        left: 0;
      }
      
      .overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0,0,0,0.5);
        z-index: 99;
        display: none;
      }
      
      .overlay.active {
        display: block;
      }
    }
  </style>
</head>
<body>
  <!-- Top Navigation -->
  <nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 md:px-6 py-3 flex justify-between items-center">
      <div class="flex items-center space-x-4">
        <button id="mobile-menu-button" class="md:hidden text-gray-600">
          <i class="fas fa-bars text-xl"></i>
        </button>
        <div class="flex items-center">
          <i class="fas fa-dumbbell text-2xl text-emerald-500"></i>
          <h1 class="text-xl text-gray-800 font-bold ml-2">Fit<span class="text-emerald-500">Track</span></h1>
        </div>
      </div>
      <div class="flex items-center space-x-4">
        <div class="hidden md:flex items-center space-x-4">
          <div class="relative group">
            <button class="p-2 text-gray-600 hover:text-indigo-500">
              <i class="fas fa-bell text-xl"></i>
              <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full"></span>
            </button>
            <div class="hidden group-hover:block absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-xl z-50">
              <div class="p-4 border-b">
                <h3 class="font-bold">Notifications</h3>
              </div>
              <div class="max-h-60 overflow-y-auto">
                <a href="#" class="block p-3 hover:bg-gray-50 border-b">
                  <p class="font-medium">Your friend just completed a challenge!</p>
                  <p class="text-sm text-gray-500">2 min ago</p>
                </a>
                <a href="#" class="block p-3 hover:bg-gray-50 border-b">
                  <p class="font-medium">New weekly challenge unlocked</p>
                  <p class="text-sm text-gray-500">1 hour ago</p>
                </a>
                <a href="#" class="block p-3 hover:bg-gray-50">
                  <p class="font-medium">You're 100 XP away from Level 4!</p>
                  <p class="text-sm text-gray-500">3 hours ago</p>
                </a>
              </div>
            </div>
          </div>
          <div class="flex items-center bg-gray-100 rounded-full px-3 py-1">
            <div class="w-6 h-6 bg-indigo-500 rounded-full flex items-center justify-center text-white text-xs font-bold mr-2">L3</div>
            <span class="text-gray-700 text-sm">250/500 XP</span>
          </div>
        </div>
        <div class="w-8 h-8 bg-gray-200 rounded-full overflow-hidden cursor-pointer">
          <img src="https://randomuser.me/api/portraits/lego/1.jpg" alt="Avatar" class="w-full h-full object-cover">
        </div>
      </div>
    </div>
  </nav>

  <div class="flex relative">
    <!-- Mobile overlay -->
    <div class="overlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar w-64 bg-white shadow-md p-4 absolute md:relative">
      <div class="flex items-center mb-8 p-2 bg-gray-50 rounded-lg">
        <div class="w-12 h-12 bg-gray-200 rounded-full overflow-hidden mr-3">
          <img src="https://randomuser.me/api/portraits/lego/1.jpg" alt="Avatar" class="w-full h-full object-cover">
        </div>
        <div>
          <h3 class="font-bold">Fitness Explorer</h3>
          <p class="text-xs text-gray-500">Level 3 Adventurer</p>
        </div>
      </div>
      
      <ul class="space-y-1">
        <li>
          <a href="#" class="flex items-center p-3 text-indigo-600 rounded nav-item active">
            <i class="fas fa-home mr-3 text-indigo-500"></i> 
            <span>Dashboard</span>
          </a>
        </li>

        <li>
          <a href="workoutVideos.html" class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded nav-item">
            <i class="fas fa-video mr-3 text-red-500"></i>
            <span>Workout Videos</span>
          </a>
        </li>
                
        <li>
          <a href="calorieCalculator.html" class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded nav-item">
            <i class="fas fa-calculator mr-3 text-blue-500"></i>
            <span>Calorie Calculator</span>
          </a>
        </li>



        <li>
          <a href="dailyChallenges.html" class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded nav-item">
            <i class="fas fa-trophy mr-3 text-yellow-500"></i> 
            <span>Daily Challenges</span>
          </a>
        </li>

        <li>
          <a href="gamifiedWorkout.html" class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded nav-item">
            <i class="fas fa-dumbbell mr-3 text-blue-500"></i> 
            <span>Workout Plans</span>
          </a>
        </li>

        
        <li>
          <a href="fitnessQuiz.html" class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded nav-item">
            <i class="fas fa-question-circle mr-3 text-purple-500"></i> 
            <span>Fitness Quiz</span>
          </a>
        </li>

        <li>
          <a href="community.html" class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded nav-item">
            <i class="fas fa-users mr-3 text-pink-500"></i> 
            <span>Community</span>
          </a>
        </li>
        


      
      <div class="absolute bottom-4 left-4 right-4">
        <div class="bg-indigo-50 p-4 rounded-lg">
          <h4 class="font-bold text-sm mb-2 text-indigo-800">Need motivation?</h4>
          <p class="text-xs text-indigo-600 mb-2">"The only bad workout is the one that didn't happen."</p>
          <button onclick="getInspired()" class="w-full bg-indigo-500 text-white text-xs py-1 rounded hover:bg-indigo-600">
            Get Inspired
          </button>
        </div>
      </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 p-4 md:p-8">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Your Fitness Dashboard</h2>
        <div class="flex items-center space-x-2">
          <span class="text-sm text-gray-500 hidden md:block">Last workout: Today, 8:15 AM</span>
          <button class="bg-indigo-500 text-white p-2 rounded-full hover:bg-indigo-600">
            <i class="fas fa-sync-alt"></i>
          </button>
        </div>
      </div>
      
      <!-- Stats Overview -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stats-card bg-white p-4 rounded-xl shadow transition-all duration-300">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-indigo-100 text-indigo-500 mr-4">
              <i class="fas fa-fire text-xl"></i>
            </div>
            <div>
              <p class="text-gray-500 text-sm">Current Streak</p>
              <h3 class="text-xl font-bold">7 days</h3>
              <div class="flex items-center mt-1">
                <div class="w-full bg-gray-200 rounded-full h-1.5 mr-2">
                  <div class="bg-indigo-500 h-1.5 rounded-full" style="width: 70%"></div>
                </div>
                <span class="text-xs text-indigo-600">70% weekly goal</span>
              </div>
            </div>
          </div>
        </div>
        
        <div class="stats-card bg-white p-4 rounded-xl shadow transition-all duration-300">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-emerald-100 text-emerald-500 mr-4">
              <i class="fas fa-trophy text-xl"></i>
            </div>
            <div>
              <p class="text-gray-500 text-sm">Completed Challenges</p>
              <h3 class="text-xl font-bold">24</h3>
              <div class="flex items-center mt-1">
                <div class="w-full bg-gray-200 rounded-full h-1.5 mr-2">
                  <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 80%"></div>
                </div>
                <span class="text-xs text-emerald-600">3 more to level up</span>
              </div>
            </div>
          </div>
        </div>
        
        <div class="stats-card bg-white p-4 rounded-xl shadow transition-all duration-300">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-amber-100 text-amber-500 mr-4">
              <i class="fas fa-bolt text-xl"></i>
            </div>
            <div>
              <p class="text-gray-500 text-sm">Energy Points</p>
              <h3 class="text-xl font-bold">85/100</h3>
              <div class="flex items-center mt-1">
                <div class="w-full bg-gray-200 rounded-full h-1.5 mr-2">
                  <div class="bg-amber-500 h-1.5 rounded-full" style="width: 85%"></div>
                </div>
                <span class="text-xs text-amber-600">Recharge with a workout</span>
              </div>
            </div>
          </div>
        </div>
        
        <div class="stats-card bg-white p-4 rounded-xl shadow transition-all duration-300">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-500 mr-4">
              <i class="fas fa-heartbeat text-xl"></i>
            </div>
            <div>
              <p class="text-gray-500 text-sm">Weekly Activity</p>
              <h3 class="text-xl font-bold">4.5h/7h</h3>
              <div class="flex items-center mt-1">
                <div class="w-full bg-gray-200 rounded-full h-1.5 mr-2">
                  <div class="bg-purple-500 h-1.5 rounded-full" style="width: 64%"></div>
                </div>
                <span class="text-xs text-purple-600">64% of goal</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Today's Challenge -->
          <div class="bg-white p-5 rounded-xl shadow">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xl font-semibold">Today's Featured Challenge</h3>
              <span class="text-sm bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full">50 XP</span>
            </div>
            
            <div class="border border-indigo-100 rounded-xl p-4 bg-gradient-to-r from-indigo-50 to-blue-50">
              <div class="flex flex-col md:flex-row items-start">
                <div class="w-full md:w-1/3 mb-4 md:mb-0 md:mr-4">
                  <div class="bg-indigo-500 rounded-lg overflow-hidden aspect-video flex items-center justify-center">
                    <i class="fas fa-running text-white text-4xl"></i>
                  </div>
                </div>
                <div class="flex-1">
                  <div class="flex items-center mb-2">
                    <span class="bg-indigo-500 text-white text-xs px-2 py-1 rounded mr-2">HIIT</span>
                    <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 15 min</span>
                  </div>
                  <h4 class="font-bold text-lg mb-2">15-Minute HIIT Blast</h4>
                  <p class="text-gray-600 mb-3">Complete this high-intensity workout to earn XP and unlock the "Energizer" badge!</p>
                  
                  <div class="flex flex-wrap items-center justify-between">
                    <div class="w-full md:w-auto mb-3 md:mb-0">
                      <div class="flex items-center">
                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                          <div class="bg-indigo-500 h-2 rounded-full progress-bar" style="width: 30%"></div>
                        </div>
                        <span class="text-xs text-gray-500">3/10 done</span>
                      </div>
                    </div>
                    
                    <div class="flex space-x-2">
                      <button onclick="startWorkout()" class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 flex items-center">
                        <i class="fas fa-play mr-2"></i> Start Now
                      </button>
                      <button class="bg-white border border-indigo-500 text-indigo-500 px-4 py-2 rounded-lg hover:bg-indigo-50 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i> Details
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Weekly Progress -->
          <div class="bg-white p-5 rounded-xl shadow">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xl font-semibold">Weekly Progress</h3>
              <a href="progressTracking.php" class="text-sm text-indigo-500 hover:text-indigo-700">View Details</a>
            </div>
            
            <div class="grid grid-cols-4 gap-2 mb-4">
              <div class="text-center">
                <div class="h-24 bg-emerald-100 rounded-lg flex items-center justify-center mb-1">
                  <span class="text-2xl font-bold text-emerald-600">4</span>
                </div>
                <p class="text-xs text-gray-600">Workouts</p>
              </div>
              <div class="text-center">
                <div class="h-24 bg-blue-100 rounded-lg flex items-center justify-center mb-1">
                  <span class="text-2xl font-bold text-blue-600">2.3</span>
                </div>
                <p class="text-xs text-gray-600">Active Hours</p>
              </div>
              <div class="text-center">
                <div class="h-24 bg-amber-100 rounded-lg flex items-center justify-center mb-1">
                  <span class="text-2xl font-bold text-amber-600">12</span>
                </div>
                <p class="text-xs text-gray-600">Challenges</p>
              </div>
              <div class="text-center">
                <div class="h-24 bg-purple-100 rounded-lg flex items-center justify-center mb-1">
                  <span class="text-2xl font-bold text-purple-600">350</span>
                </div>
                <p class="text-xs text-gray-600">XP Earned</p>
              </div>
            </div>
            
            <div class="bg-gray-50 p-3 rounded-lg">
              <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium">Weekly Goal: 7 workouts</span>
                <span class="text-sm text-gray-500">4/7 (57%)</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-indigo-500 h-2.5 rounded-full" style="width: 57%"></div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Right Column -->
        <div class="space-y-6">
          <!-- Quick Actions -->
          <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4">Quick Actions</h3>
            
            <div class="space-y-3">
              <button onclick="navigateTo('gamifiedWorkout.php')" class="w-full flex items-center p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-500 mr-3">
                  <i class="fas fa-dumbbell"></i>
                </div>
                <div class="text-left">
                  <h4 class="font-medium">Start Workout</h4>
                  <p class="text-xs text-gray-500">Strength Training - Arms & Core</p>
                </div>
                <i class="fas fa-chevron-right ml-auto text-gray-400"></i>
              </button>
              
              <button onclick="navigateTo('fitnessQuiz.php')" class="w-full flex items-center p-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-lg hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-500 mr-3">
                  <i class="fas fa-question-circle"></i>
                </div>
                <div class="text-left">
                  <h4 class="font-medium">Take Fitness Quiz</h4>
                  <p class="text-xs text-gray-500">Earn bonus XP!</p>
                </div>
                <i class="fas fa-chevron-right ml-auto text-gray-400"></i>
              </button>
              
              <button onclick="navigateTo('community.php')" class="w-full flex items-center p-3 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-pink-100 rounded-full flex items-center justify-center text-pink-500 mr-3">
                  <i class="fas fa-users"></i>
                </div>
                <div class="text-left">
                  <h4 class="font-medium">Join Community</h4>
                  <p class="text-xs text-gray-500">Connect with others</p>
                </div>
                <i class="fas fa-chevron-right ml-auto text-gray-400"></i>
              </button>
            </div>
          </div>
          
          <!-- Recent Badges -->
          <div class="bg-white p-5 rounded-xl shadow">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xl font-semibold">Recent Badges</h3>
              <a href="#" class="text-sm text-indigo-500 hover:text-indigo-700">View All</a>
            </div>
            
            <div class="grid grid-cols-3 gap-3">
              <div class="text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-2 badge">
                  <i class="fas fa-fire text-2xl text-amber-500"></i>
                </div>
                <p class="text-xs font-medium">7-Day Streak</p>
              </div>
              <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-2 badge">
                  <i class="fas fa-heartbeat text-2xl text-emerald-500"></i>
                </div>
                <p class="text-xs font-medium">Cardio Pro</p>
              </div>
              <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2 badge">
                  <i class="fas fa-water text-2xl text-blue-500"></i>
                </div>
                <p class="text-xs font-medium">Hydration</p>
              </div>
            </div>
          </div>
          
          <!-- Hydration Tracker -->
          <div class="bg-white p-5 rounded-xl shadow">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xl font-semibold">Hydration Tracker</h3>
              <span class="text-sm bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Daily</span>
            </div>
            
            <div class="bg-blue-50 p-4 rounded-lg">
              <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium">Water Intake</span>
                <span class="text-sm font-bold text-blue-600">4/8 glasses</span>
              </div>
              
              <div class="grid grid-cols-8 gap-1 mb-3">
                <div class="h-8 bg-blue-200 rounded flex items-center justify-center">
                  <i class="fas fa-check text-blue-600 text-xs"></i>
                </div>
                <div class="h-8 bg-blue-200 rounded flex items-center justify-center">
                  <i class="fas fa-check text-blue-600 text-xs"></i>
                </div>
                <div class="h-8 bg-blue-200 rounded flex items-center justify-center">
                  <i class="fas fa-check text-blue-600 text-xs"></i>
                </div>
                <div class="h-8 bg-blue-200 rounded flex items-center justify-center">
                  <i class="fas fa-check text-blue-600 text-xs"></i>
                </div>
                <div class="h-8 bg-blue-100 rounded"></div>
                <div class="h-8 bg-blue-100 rounded"></div>
                <div class="h-8 bg-blue-100 rounded"></div>
                <div class="h-8 bg-blue-100 rounded"></div>
              </div>
              
              <button class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 flex items-center justify-center">
                <i class="fas fa-plus mr-2"></i> Add Glass
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Recent Activity -->
      <div class="bg-white p-5 rounded-xl shadow mt-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-xl font-semibold">Recent Activity</h3>
          <a href="#" class="text-indigo-500 hover:text-indigo-700 text-sm flex items-center">
            View All <i class="fas fa-chevron-right ml-1 text-xs"></i>
          </a>
        </div>
        
        <div class="space-y-3">
          <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg transition-all">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-500 mr-3 mt-1">
              <i class="fas fa-check"></i>
            </div>
            <div class="flex-1">
              <p class="font-medium">Completed "Morning Mobility" challenge</p>
              <p class="text-sm text-gray-500">Today at 8:15 AM • 25 XP earned</p>
              <div class="mt-1 flex items-center">
                <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full">+25 XP</span>
              </div>
            </div>
          </div>
          
          <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg transition-all">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-500 mr-3 mt-1">
              <i class="fas fa-trophy"></i>
            </div>
            <div class="flex-1">
              <p class="font-medium">Unlocked "Weekend Warrior" badge</p>
              <p class="text-sm text-gray-500">Yesterday at 6:30 PM</p>
              <div class="mt-1 flex items-center">
                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full">New Badge</span>
              </div>
            </div>
          </div>
          
          <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg transition-all">
            <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center text-amber-500 mr-3 mt-1">
              <i class="fas fa-bolt"></i>
            </div>
            <div class="flex-1">
              <p class="font-medium">New personal record: 12 pushups!</p>
              <p class="text-sm text-gray-500">Yesterday at 6:25 PM</p>
              <div class="mt-1 flex items-center">
                <span class="text-xs bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full">+10 XP</span>
                <span class="text-xs bg-gray-100 text-gray-800 px-2 py-0.5 rounded-full ml-2">PR</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Mobile Bottom Navigation -->
  <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white shadow-lg border-t">
    <div class="flex justify-around">
      <a href="#" class="p-3 text-indigo-500 flex flex-col items-center">
        <i class="fas fa-home mb-1"></i>
        <span class="text-xs">Home</span>
      </a>
      <a href="dailyChallenges.php" class="p-3 text-gray-500 flex flex-col items-center">
        <i class="fas fa-trophy mb-1"></i>
        <span class="text-xs">Challenges</span>
      </a>
      <a href="gamifiedWorkout.php" class="p-3 text-gray-500 flex flex-col items-center">
        <i class="fas fa-dumbbell mb-1"></i>
        <span class="text-xs">Workouts</span>
      </a>
      <a href="progressTracking.php" class="p-3 text-gray-500 flex flex-col items-center">
        <i class="fas fa-chart-line mb-1"></i>
        <span class="text-xs">Progress</span>
      </a>
    </div>
  </div>

  <script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
      document.querySelector('.sidebar').classList.toggle('active');
      document.querySelector('.overlay').classList.toggle('active');
    });
    
    document.querySelector('.overlay').addEventListener('click', function() {
      this.classList.remove('active');
      document.querySelector('.sidebar').classList.remove('active');
    });
    
    function navigateTo(page) {
      window.location.href = page;
    }

    function startWorkout() { 
      // In a real app, this would redirect to the workout page
      alert("Starting today's challenge! Redirecting to workout...");
      setTimeout(() => {
        window.location.href = "gamifiedWorkout.php";
      }, 1000);
    }
    
    // Motivational quotes array
    const motivationalQuotes = [
      {
        quote: "The only bad workout is the one that didn't happen.",
        author: "Unknown"
      },
      {
        quote: "Strength does not come from the body. It comes from the will.",
        author: "Gandhi"
      },
      {
        quote: "The difference between try and triumph is a little umph.",
        author: "Marvin Phillips"
      },
      {
        quote: "The hard days are the best because that's when champions are made.",
        author: "Gabrielle Reece"
      },
      {
        quote: "You don't have to be great to start, but you have to start to be great.",
        author: "Zig Ziglar"
      },
      {
        quote: "The only place where success comes before work is in the dictionary.",
        author: "Vidal Sassoon"
      },
      {
        quote: "Your body can stand almost anything. It's your mind that you have to convince.",
        author: "Andrew Murphy"
      },
      {
        quote: "Success is usually the culmination of controlling failure.",
        author: "Sylvester Stallone"
      },
      {
        quote: "The clock is ticking. Are you becoming the person you want to be?",
        author: "Greg Plitt"
      },
      {
        quote: "If you want something you've never had, you must be willing to do something you've never done.",
        author: "Thomas Jefferson"
      }
    ];

    // Function to show a motivational quote modal
    function getInspired() {
      // Get a random quote
      const randomIndex = Math.floor(Math.random() * motivationalQuotes.length);
      const quote = motivationalQuotes[randomIndex];
      
      // Create modal if it doesn't exist
      if (!document.getElementById('inspirationModal')) {
        const modal = document.createElement('div');
        modal.id = 'inspirationModal';
        modal.className = 'fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50 transition-opacity';
        modal.innerHTML = `
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full mx-4 transform transition-all">
            <div class="p-6">
              <div class="text-center">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <i class="fas fa-lightbulb text-2xl text-indigo-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1" id="quoteText"></h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 italic" id="quoteAuthor"></p>
              </div>
              <div class="mt-6 flex justify-between">
                <button onclick="closeInspiration()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                  Close
                </button>
                <button onclick="getAnotherQuote()" class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition-colors">
                  Another Quote
                </button>
              </div>
            </div>
          </div>
        `;
        document.body.appendChild(modal);
      }
      
      // Show modal and set quote
      const modal = document.getElementById('inspirationModal');
      document.getElementById('quoteText').textContent = `"${quote.quote}"`;
      document.getElementById('quoteAuthor').textContent = `— ${quote.author}`;
      modal.classList.remove('hidden');
      
      // Add animation
      setTimeout(() => {
        const modalContent = modal.querySelector('div');
        modalContent.classList.add('scale-100');
        modalContent.classList.remove('scale-95');
      }, 10);
    }
    
    // Function to close the inspiration modal
    function closeInspiration() {
      const modal = document.getElementById('inspirationModal');
      modal.classList.add('opacity-0');
      setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('opacity-0');
      }, 300);
    }
    
    // Function to get another quote
    function getAnotherQuote() {
      const randomIndex = Math.floor(Math.random() * motivationalQuotes.length);
      const quote = motivationalQuotes[randomIndex];
      
      // Update quote with fade effect
      const quoteText = document.getElementById('quoteText');
      const quoteAuthor = document.getElementById('quoteAuthor');
      
      quoteText.classList.add('opacity-0');
      quoteAuthor.classList.add('opacity-0');
      
      setTimeout(() => {
        quoteText.textContent = `"${quote.quote}"`;
        quoteAuthor.textContent = `— ${quote.author}`;
        
        quoteText.classList.remove('opacity-0');
        quoteAuthor.classList.remove('opacity-0');
      }, 300);
    }
    
    // Add event listener to the Get Inspired button
    document.addEventListener('DOMContentLoaded', function() {
      const inspireButton = document.querySelector('.bg-indigo-500.text-white.text-xs.py-1.rounded');
      if (inspireButton) {
        inspireButton.addEventListener('click', getInspired);
      }
      
      // Animate elements on load
      // Animate progress bars
      const progressBars = document.querySelectorAll('.progress-bar');
      progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => {
          bar.style.width = width;
        }, 100);
      });
      
      // Add animation to stats cards
      const statsCards = document.querySelectorAll('.stats-card');
      statsCards.forEach((card, index) => {
        setTimeout(() => {
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, 100 * index);
      });
    });
  </script>

  <style>
    /* Add these styles for the modal animations */
    #inspirationModal {
      opacity: 1;
      transition: opacity 0.3s ease-out;
    }
    
    #inspirationModal.opacity-0 {
      opacity: 0;
    }
    
    #inspirationModal > div {
      transform: scale(0.95);
      transition: transform 0.3s ease-out;
    }
    
    #inspirationModal > div.scale-100 {
      transform: scale(1);
    }
    
    #quoteText, #quoteAuthor {
      transition: opacity 0.3s ease-out;
    }
    
    #quoteText.opacity-0, #quoteAuthor.opacity-0 {
      opacity: 0;
    }
  </style>
</body>
</html>

<!-- Profile Summary Card -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
  <div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-bold text-gray-800">
      <i class="fas fa-user-circle mr-2 text-indigo-500"></i>Your Profile
    </h2>
    <a href="profile-setup.html" class="text-sm text-indigo-600 hover:text-indigo-800">
      <i class="fas fa-edit mr-1"></i>Edit
    </a>
  </div>
  
  <div id="profileSummary" class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php if ($profileData): ?>
      <!-- Personal stats section -->
      <div class="bg-gray-50 p-4 rounded-lg">
        <h3 class="font-semibold text-gray-700 mb-3">Personal Stats</h3>
        <div class="space-y-2">
          <div class="flex justify-between">
            <span class="text-gray-600">Age:</span>
            <span class="font-medium"><?php echo $profileData['age']; ?> years</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Gender:</span>
            <span class="font-medium"><?php echo $profileData['gender']; ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Height:</span>
            <span class="font-medium"><?php echo $profileData['height']; ?> cm</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Weight:</span>
            <span class="font-medium"><?php echo $profileData['weight']; ?> kg</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">BMI:</span>
            <span class="font-medium">
              <?php 
                $heightInMeters = $profileData['height'] / 100;
                $bmi = round($profileData['weight'] / ($heightInMeters * $heightInMeters), 1);
                echo $bmi;
              ?>
            </span>
          </div>
        </div>
      </div>
      
      <!-- Fitness goals section -->
      <div class="bg-gray-50 p-4 rounded-lg">
        <h3 class="font-semibold text-gray-700 mb-3">Fitness Goals</h3>
        <div class="space-y-2">
          <div class="flex justify-between">
            <span class="text-gray-600">Fitness Level:</span>
            <span class="font-medium"><?php echo $profileData['fitness_level']; ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Primary Goal:</span>
            <span class="font-medium"><?php echo $profileData['primary_goal'] ?: 'Not specified'; ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Weekly Target:</span>
            <span class="font-medium"><?php echo $profileData['weekly_target'] ?: 'Not specified'; ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Workout Types:</span>
            <span class="font-medium"><?php echo $profileData['workout_types'] ?: 'Not specified'; ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Diet:</span>
            <span class="font-medium"><?php echo $profileData['dietary_preferences'] ?: 'No specific diet'; ?></span>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="col-span-2 bg-yellow-50 border-l-4 border-yellow-400 p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <i class="fas fa-exclamation-circle text-yellow-400"></i>
          </div>
          <div class="ml-3">
            <p class="text-sm text-yellow-700">
              Profile data not found. Please complete your profile to personalize your fitness journey.
            </p>
            <p class="mt-3">
              <a href="profile-setup.html" class="font-medium text-yellow-700 hover:text-yellow-600 underline">
                Complete your profile <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </p>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
