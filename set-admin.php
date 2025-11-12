<?php
// setup_admin.php - Admin Setup and Validation Script
// Place this file in the root directory and delete after setup is complete

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

// Security: Setup key to prevent unauthorized access
// Change this to a random string and delete this file after setup
define('SETUP_KEY', 'XVD_SETUP_2024_SECURE_KEY_DELETE_AFTER_USE');

$success = '';
$error = '';
$step = $_GET['step'] ?? 'verify';

// Check if setup key is provided for security
if (!isset($_GET['key']) || $_GET['key'] !== SETUP_KEY) {
    if ($step !== 'verify') {
        die('
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Setup - Unauthorized Access</title>
            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        </head>
        <body class="bg-red-100 min-h-screen flex items-center justify-center">
            <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
                <h1 class="text-2xl font-bold text-red-600 mb-4">Unauthorized Access</h1>
                <p class="text-gray-700 mb-4">Setup key is required to access this page.</p>
                <p class="text-sm text-gray-500">Contact the system administrator.</p>
            </div>
        </body>
        </html>');
    }
}

$db = getDB();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'verify_key') {
        $setupKey = $_POST['setup_key'] ?? '';
        if ($setupKey === SETUP_KEY) {
            header('Location: setup_admin.php?step=setup&key=' . urlencode(SETUP_KEY));
            exit;
        } else {
            $error = 'Invalid setup key. Please check and try again.';
        }
    }
    
    if ($action === 'setup_admin' && isset($_GET['key']) && $_GET['key'] === SETUP_KEY) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $email = trim($_POST['email'] ?? '');
        
        // Validation
        if (empty($username)) {
            $error = 'Username is required.';
        } elseif (empty($password)) {
            $error = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email address.';
        } else {
            if (!$db->isConnected()) {
                $error = 'Database connection failed. Please check your database configuration.';
            } else {
                try {
                    // Check if admin user already exists
                    $existingAdmin = $db->fetch("SELECT id FROM admin_users WHERE username = ?", [$username]);
                    
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    
                    if ($existingAdmin) {
                        // Update existing admin
                        $result = $db->execute(
                            "UPDATE admin_users SET password_hash = ?, email = ? WHERE username = ?",
                            [$passwordHash, $email, $username]
                        );
                        
                        if ($result) {
                            $success = "Admin user '$username' updated successfully!";
                        } else {
                            $error = 'Failed to update admin user.';
                        }
                    } else {
                        // Create new admin
                        $result = $db->execute(
                            "INSERT INTO admin_users (username, password_hash, email, created_at) VALUES (?, ?, ?, NOW())",
                            [$username, $passwordHash, $email]
                        );
                        
                        if ($result) {
                            $success = "Admin user '$username' created successfully!";
                        } else {
                            $error = 'Failed to create admin user.';
                        }
                    }
                } catch (Exception $e) {
                    $error = 'Database error: ' . $e->getMessage();
                }
            }
        }
    }
    
    if ($action === 'test_login' && isset($_GET['key']) && $_GET['key'] === SETUP_KEY) {
        $testUsername = trim($_POST['test_username'] ?? '');
        $testPassword = $_POST['test_password'] ?? '';
        
        if (empty($testUsername) || empty($testPassword)) {
            $error = 'Please enter both username and password to test.';
        } else {
            if (!$db->isConnected()) {
                $error = 'Database connection failed.';
            } else {
                $admin = $db->fetch(
                    "SELECT username, password_hash, email, created_at, last_login FROM admin_users WHERE username = ?",
                    [$testUsername]
                );
                
                if ($admin && password_verify($testPassword, $admin['password_hash'])) {
                    $success = "✅ Login test successful! Credentials are valid.";
                    $success .= "<br><strong>Username:</strong> " . htmlspecialchars($admin['username']);
                    $success .= "<br><strong>Email:</strong> " . htmlspecialchars($admin['email'] ?? 'Not set');
                    $success .= "<br><strong>Created:</strong> " . htmlspecialchars($admin['created_at']);
                    $success .= "<br><strong>Last Login:</strong> " . htmlspecialchars($admin['last_login'] ?? 'Never');
                } else {
                    $error = '❌ Login test failed! Invalid username or password.';
                }
            }
        }
    }
}

// Get current admin users for display
$adminUsers = [];
if ($db->isConnected()) {
    $adminUsers = $db->fetchAll("SELECT username, email, created_at, last_login FROM admin_users ORDER BY created_at DESC");
}

// Check database connection status
$dbStatus = $db->isConnected() ? 'Connected' : 'Failed';
$dbStatusClass = $db->isConnected() ? 'text-green-600' : 'text-red-600';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - X Video Downloader</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-gray-900 via-blue-900 to-black min-h-screen">
    <div class="container mx-auto px-4 py-8">
        
        <?php if ($step === 'verify'): ?>
        <!-- Step 1: Verify Setup Key -->
        <div class="max-w-md mx-auto">
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                <div class="text-center mb-8">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 w-20 h-20 rounded-xl mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-key text-4xl text-white"></i>
                    </div>
                    <h1 class="text-3xl font-bold text-white mb-2">Admin Setup</h1>
                    <p class="text-gray-300 text-sm">Enter setup key to continue</p>
                </div>
                
                <?php if ($error): ?>
                <div class="mb-6 p-4 bg-red-500/20 border border-red-500 rounded-lg text-red-200">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="verify_key">
                    <div class="mb-6">
                        <label for="setup_key" class="block text-white text-sm font-semibold mb-2">
                            <i class="fas fa-shield-alt mr-2"></i>Setup Key
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="setup_key" 
                                name="setup_key" 
                                required
                                class="w-full px-4 py-3 pr-12 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-base"
                                placeholder="Enter setup key"
                            >
                            <button 
                                type="button" 
                                id="toggleSetupKey" 
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-white focus:outline-none"
                                onclick="togglePasswordVisibility('setup_key', 'setupKeyIcon')"
                            >
                                <i id="setupKeyIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105"
                    >
                        <i class="fas fa-unlock mr-2"></i>Continue to Setup
                    </button>
                </form>
                
                <div class="mt-6 p-4 bg-yellow-500/20 border border-yellow-500 rounded-lg">
                    <p class="text-yellow-200 text-xs">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Security Notice:</strong> This setup page should be deleted after use. The setup key is defined in the file.
                    </p>
                </div>
                
                <!-- Setup Key Hint -->
                <div class="mt-4 p-3 bg-blue-500/20 border border-blue-500 rounded-lg">
                    <p class="text-blue-200 text-xs">
                        <i class="fas fa-lightbulb mr-2"></i>
                        <strong>Hint:</strong> The setup key is: <code class="bg-black/30 px-2 py-1 rounded">XVD_SETUP_2024_SECURE_KEY_DELETE_AFTER_USE</code>
                    </p>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <!-- Step 2: Admin Setup Interface -->
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-white mb-2">Admin Setup & Validation</h1>
                <p class="text-gray-300">Manage admin users for X Video Downloader</p>
            </div>
            
            <!-- Database Status -->
            <div class="mb-6 p-4 bg-white/10 backdrop-blur-lg rounded-lg border border-white/20">
                <div class="flex items-center justify-between">
                    <span class="text-white font-semibold">Database Status:</span>
                    <span class="<?php echo $dbStatusClass; ?> font-bold">
                        <i class="fas fa-<?php echo $db->isConnected() ? 'check-circle' : 'times-circle'; ?> mr-1"></i>
                        <?php echo $dbStatus; ?>
                    </span>
                </div>
            </div>
            
            <?php if ($success): ?>
            <div class="mb-6 p-4 bg-green-500/20 border border-green-500 rounded-lg text-green-200">
                <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500 rounded-lg text-red-200">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Create/Update Admin User -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                    <h2 class="text-2xl font-bold text-white mb-6">
                        <i class="fas fa-user-plus mr-2"></i>Create/Update Admin User
                    </h2>
                    
                    <form method="POST" action="" class="space-y-4">
                        <input type="hidden" name="action" value="setup_admin">
                        
                        <div>
                            <label for="username" class="block text-white text-sm font-semibold mb-2">
                                <i class="fas fa-user mr-2"></i>Username
                            </label>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                required
                                value="XVD"
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-base"
                                placeholder="Enter username"
                            >
                        </div>
                        
                        <div>
                            <label for="email" class="block text-white text-sm font-semibold mb-2">
                                <i class="fas fa-envelope mr-2"></i>Email (Optional)
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                value="msa.masum.bd@gmail.com"
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-base"
                                placeholder="admin@example.com"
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
                                    value="masum@10"
                                    class="w-full px-4 py-3 pr-12 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-base"
                                    placeholder="Enter password (min 6 characters)"
                                >
                                <button 
                                    type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-white focus:outline-none"
                                    onclick="togglePasswordVisibility('password', 'passwordIcon')"
                                >
                                    <i id="passwordIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div>
                            <label for="confirm_password" class="block text-white text-sm font-semibold mb-2">
                                <i class="fas fa-lock mr-2"></i>Confirm Password
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="confirm_password" 
                                    name="confirm_password" 
                                    required
                                    value="masum@10"
                                    class="w-full px-4 py-3 pr-12 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-base"
                                    placeholder="Confirm password"
                                >
                                <button 
                                    type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-white focus:outline-none"
                                    onclick="togglePasswordVisibility('confirm_password', 'confirmPasswordIcon')"
                                >
                                    <i id="confirmPasswordIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button 
                            type="submit" 
                            class="w-full bg-gradient-to-r from-green-500 to-green-700 hover:from-green-600 hover:to-green-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
                        >
                            <i class="fas fa-save mr-2"></i>Create/Update Admin
                        </button>
                    </form>
                </div>
                
                <!-- Test Login -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                    <h2 class="text-2xl font-bold text-white mb-6">
                        <i class="fas fa-vial mr-2"></i>Test Login Credentials
                    </h2>
                    
                    <form method="POST" action="" class="space-y-4">
                        <input type="hidden" name="action" value="test_login">
                        
                        <div>
                            <label for="test_username" class="block text-white text-sm font-semibold mb-2">
                                <i class="fas fa-user mr-2"></i>Username
                            </label>
                            <input 
                                type="text" 
                                id="test_username" 
                                name="test_username" 
                                required
                                value="XVD"
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-base"
                                placeholder="Enter username to test"
                            >
                        </div>
                        
                        <div>
                            <label for="test_password" class="block text-white text-sm font-semibold mb-2">
                                <i class="fas fa-lock mr-2"></i>Password
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="test_password" 
                                    name="test_password" 
                                    required
                                    value="masum@10"
                                    class="w-full px-4 py-3 pr-12 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-base"
                                    placeholder="Enter password to test"
                                >
                                <button 
                                    type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-white focus:outline-none"
                                    onclick="togglePasswordVisibility('test_password', 'testPasswordIcon')"
                                >
                                    <i id="testPasswordIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button 
                            type="submit" 
                            class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
                        >
                            <i class="fas fa-check mr-2"></i>Test Login
                        </button>
                    </form>
                    
                    <div class="mt-6 pt-6 border-t border-white/20">
                        <h3 class="text-white font-semibold mb-3">Quick Actions</h3>
                        <div class="space-y-2">
                            <a 
                                href="/admin/login.php" 
                                target="_blank"
                                class="block w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition text-center"
                            >
                                <i class="fas fa-external-link-alt mr-2"></i>Go to Admin Login
                            </a>
                            <a 
                                href="/" 
                                target="_blank"
                                class="block w-full bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition text-center"
                            >
                                <i class="fas fa-home mr-2"></i>View Main Site
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Current Admin Users -->
            <?php if (!empty($adminUsers)): ?>
            <div class="mt-8 bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                <h2 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-users mr-2"></i>Current Admin Users
                </h2>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-white/20">
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Last Login</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            <?php foreach ($adminUsers as $user): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                    <i class="fas fa-user mr-2"></i><?php echo htmlspecialchars($user['username']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    <?php echo htmlspecialchars($user['email'] ?? 'Not set'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    <?php echo htmlspecialchars($user['created_at']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    <?php echo htmlspecialchars($user['last_login'] ?? 'Never'); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Security Warning -->
            <div class="mt-8 p-6 bg-red-500/20 border border-red-500 rounded-lg">
                <h3 class="text-red-200 font-bold mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Security Warning
                </h3>
                <p class="text-red-200 text-sm mb-3">
                    This setup file contains sensitive functionality and should be deleted after completing the admin setup.
                </p>
                <div class="bg-black/30 p-3 rounded font-mono text-xs text-red-100">
                    <strong>To delete this file, run:</strong><br>
                    rm setup_admin.php
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Password visibility toggle function
        function togglePasswordVisibility(fieldId, iconId) {
            const passwordField = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(iconId);
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.className = 'fas fa-eye-slash';
            } else {
                passwordField.type = 'password';
                eyeIcon.className = 'fas fa-eye';
            }
        }

        // Auto-fill confirm password when password changes
        document.getElementById('password')?.addEventListener('input', function() {
            document.getElementById('confirm_password').value = this.value;
        });

        // Copy credentials functionality
        function copyCredentials() {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const credentials = `Username: ${username}\nPassword: ${password}`;
            
            navigator.clipboard.writeText(credentials).then(function() {
                // Show temporary success message
                const button = event.target;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check mr-2"></i>Copied!';
                button.classList.add('bg-green-600');
                
                setTimeout(function() {
                    button.innerHTML = originalText;
                    button.classList.remove('bg-green-600');
                }, 2000);
            });
        }

        // Auto-sync test credentials with main form
        document.getElementById('username')?.addEventListener('input', function() {
            document.getElementById('test_username').value = this.value;
        });

        document.getElementById('password')?.addEventListener('input', function() {
            document.getElementById('test_password').value = this.value;
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+Shift+P to toggle password visibility
            if (e.ctrlKey && e.shiftKey && e.key === 'P') {
                e.preventDefault();
                togglePasswordVisibility('password', 'passwordIcon');
            }
            // Ctrl+Shift+T to toggle test password visibility
            if (e.ctrlKey && e.shiftKey && e.key === 'T') {
                e.preventDefault();
                togglePasswordVisibility('test_password', 'testPasswordIcon');
            }
        });

        // Form validation
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const password = document.getElementById('password')?.value;
            const confirmPassword = document.getElementById('confirm_password')?.value;
            
            if (password && confirmPassword && password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
        });
    </script>
    
    <style>
        /* Enhanced input styling */
        input:focus {
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
        }
        
        /* Smooth transitions */
        input, button {
            transition: all 0.2s ease-in-out;
        }
        
        /* Password toggle button hover effect */
        button[onclick*="togglePasswordVisibility"]:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 0.375rem;
        }
        
        /* Table styling for better readability */
        .divide-y > tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        /* Code styling */
        code {
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }
    </style>
</body>
</html>