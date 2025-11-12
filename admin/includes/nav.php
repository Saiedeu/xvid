<?php
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        $db = getDB();
        if ($db->isConnected() && isset($_SESSION['admin_id'])) {
            $db->execute("UPDATE admin_users SET remember_token = NULL WHERE id = ?", [$_SESSION['admin_id']]);
        }
        if (isset($_COOKIE['admin_remember'])) {
            setcookie('admin_remember', '', time() - 3600, '/', '', false, true);
        }
        session_destroy();
        header('Location: login.php');
        exit;
    }
    $_SESSION['last_activity'] = time();
}
?>
<nav class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <i class="fab fa-x-twitter text-2xl"></i>
                <span class="text-xl font-bold">X Video Downloader Admin</span>
            </div>
            <div class="flex items-center space-x-6">
                <span class="text-sm">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
                <a href="?logout=1" class="text-sm hover:text-blue-200 transition">
                    <i class="fas fa-sign-out-alt mr-1"></i>Logout
                </a>
            </div>
        </div>
    </div>
</nav>
