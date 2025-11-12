<?php
/**
 * login.php - Admin Login Page
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

$error = '';

if (isset($_COOKIE['admin_remember']) && !isset($_SESSION['admin_logged_in'])) {
    $rememberToken = $_COOKIE['admin_remember'];
    $db = getDB();
    if ($db->isConnected()) {
        $admin = $db->fetch("SELECT * FROM admin_users WHERE remember_token = ?", [$rememberToken]);
        if ($admin) {
            $newToken = bin2hex(random_bytes(32));
            $db->execute("UPDATE admin_users SET remember_token = ? WHERE id = ?", [$newToken, $admin['id']]);
            setcookie('admin_remember', $newToken, time() + (30 * 24 * 60 * 60), '/', '', false, true);
            
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['last_activity'] = time();
        }
    }
}

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember_me']);
    
    if (!empty($username) && !empty($password)) {
        $db = getDB();
        if ($db->isConnected()) {
            $admin = $db->fetch(
                "SELECT * FROM admin_users WHERE username = ?",
                [$username]
            );
            
            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['last_activity'] = time();
                
                if ($remember) {
                    $rememberToken = bin2hex(random_bytes(32));
                    $db->execute(
                        "UPDATE admin_users SET remember_token = ? WHERE id = ?",
                        [$rememberToken, $admin['id']]
                    );
                    setcookie('admin_remember', $rememberToken, time() + (30 * 24 * 60 * 60), '/', '', false, true);
                } else {
                    if (isset($_COOKIE['admin_remember'])) {
                        setcookie('admin_remember', '', time() - 3600, '/', '', false, true);
                    }
                    $db->execute("UPDATE admin_users SET remember_token = NULL WHERE id = ?", [$admin['id']]);
                }
                
                $db->execute(
                    "UPDATE admin_users SET last_login = NOW() WHERE id = ?",
                    [$admin['id']]
                );
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Database connection failed';
        }
    } else {
        $error = 'Please fill in all fields';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - X Video Downloader</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .password-toggle {
            cursor: pointer;
            user-select: none;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-blue-900 to-black min-h-screen flex items-center justify-center">
    <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 w-full max-w-md border border-white/20">
        <div class="text-center mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-700 w-20 h-20 rounded-xl mx-auto mb-4 flex items-center justify-center">
                <i class="fab fa-x-twitter text-4xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Admin Panel</h1>
            <p class="text-gray-300 text-sm">X Video Downloader</p>
        </div>
        
        <?php if ($error): ?>
        <div class="mb-6 p-4 bg-red-500/20 border border-red-500 rounded-lg text-red-200">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="space-y-6">
            <div>
                <label for="username" class="block text-white text-sm font-semibold mb-2">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    required
                    class="w-full px-4 py-3 rounded-lg bg-gray-700 text-white placeholder-gray-400 border border-gray-500 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    placeholder="Enter your username"
                    style="color: #ffffff !important; background-color: #374151 !important;"
                >
            </div>
            
            <div>
                <label for="password" class="block text-white text-sm font-semibold mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-3 pr-12 rounded-lg bg-gray-700 text-white placeholder-gray-400 border border-gray-500 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="Enter your password"
                        style="color: #ffffff !important; background-color: #374151 !important;"
                    >
                    <button 
                        type="button" 
                        id="togglePassword" 
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white transition password-toggle"
                    >
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            
            <div class="flex items-center">
                <input 
                    type="checkbox" 
                    id="remember_me" 
                    name="remember_me" 
                    class="w-4 h-4 text-blue-600 bg-gray-800 border-gray-600 rounded focus:ring-blue-500 focus:ring-2"
                >
                <label for="remember_me" class="ml-2 text-sm text-gray-300 select-none cursor-pointer">
                    Remember me for 30 days
                </label>
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105"
            >
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="/" class="text-gray-300 hover:text-white text-sm transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </div>
    </div>
    
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'password') {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        });
    </script>
</body>
</html>
