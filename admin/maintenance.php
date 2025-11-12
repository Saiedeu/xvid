<?php
/**
 * maintenance.php - Maintenance Mode Settings
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maintenanceMode = isset($_POST['maintenance_mode']) ? '1' : '0';
    $maintenanceMessage = $_POST['maintenance_message'] ?? '';
    
    $db->execute(
        "INSERT INTO system_settings (setting_key, setting_value) VALUES ('maintenance_mode', ?) 
         ON DUPLICATE KEY UPDATE setting_value = ?",
        [$maintenanceMode, $maintenanceMode]
    );
    
    $db->execute(
        "INSERT INTO system_settings (setting_key, setting_value) VALUES ('maintenance_message', ?) 
         ON DUPLICATE KEY UPDATE setting_value = ?",
        [$maintenanceMessage, $maintenanceMessage]
    );
    
    $success = 'Maintenance settings updated successfully!';
}

$currentSettings = $db->fetchAll("SELECT setting_key, setting_value FROM system_settings");
$system = [];
foreach ($currentSettings as $setting) {
    $system[$setting['setting_key']] = $setting['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <?php include 'includes/menu.php'; ?>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-tools mr-2"></i>Maintenance Mode
        </h1>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-power-off mr-2"></i>Maintenance Settings
                </h3>
                
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="maintenance_mode" 
                            <?php echo ($system['maintenance_mode'] ?? '0') === '1' ? 'checked' : ''; ?>
                            class="form-checkbox h-6 w-6 text-blue-600 rounded focus:ring-2 focus:ring-blue-400"
                        >
                        <span class="ml-3 text-gray-700 font-semibold">Enable Maintenance Mode</span>
                    </label>
                    <p class="text-sm text-gray-500 mt-2 ml-9">When enabled, visitors will see the maintenance page. Admin access will still work.</p>
                </div>
                
                <div class="mb-4">
                    <label for="maintenance_message" class="block text-gray-700 font-semibold mb-2">Maintenance Message</label>
                    <textarea 
                        id="maintenance_message" 
                        name="maintenance_message" 
                        rows="5"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="We are currently performing scheduled maintenance. Please check back soon!"
                    ><?php echo htmlspecialchars($system['maintenance_message'] ?? 'We are currently performing scheduled maintenance. Please check back soon!'); ?></textarea>
                    <p class="text-sm text-gray-500 mt-1">This message will be displayed to visitors during maintenance</p>
                </div>
                
                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Note:</strong> The maintenance page will be shown to all visitors except administrators. You can still access the admin panel.
                    </p>
                </div>
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
            >
                <i class="fas fa-save mr-2"></i>Save Settings
            </button>
        </form>
    </div>
</body>
</html>
<?php
/**
 * maintenance.php - Maintenance Mode Settings
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maintenanceMode = isset($_POST['maintenance_mode']) ? '1' : '0';
    $maintenanceMessage = $_POST['maintenance_message'] ?? '';
    
    $db->execute(
        "INSERT INTO system_settings (setting_key, setting_value) VALUES ('maintenance_mode', ?) 
         ON DUPLICATE KEY UPDATE setting_value = ?",
        [$maintenanceMode, $maintenanceMode]
    );
    
    $db->execute(
        "INSERT INTO system_settings (setting_key, setting_value) VALUES ('maintenance_message', ?) 
         ON DUPLICATE KEY UPDATE setting_value = ?",
        [$maintenanceMessage, $maintenanceMessage]
    );
    
    $success = 'Maintenance settings updated successfully!';
}

$currentSettings = $db->fetchAll("SELECT setting_key, setting_value FROM system_settings");
$system = [];
foreach ($currentSettings as $setting) {
    $system[$setting['setting_key']] = $setting['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <?php include 'includes/menu.php'; ?>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-tools mr-2"></i>Maintenance Mode
        </h1>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-power-off mr-2"></i>Maintenance Settings
                </h3>
                
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="maintenance_mode" 
                            <?php echo ($system['maintenance_mode'] ?? '0') === '1' ? 'checked' : ''; ?>
                            class="form-checkbox h-6 w-6 text-blue-600 rounded focus:ring-2 focus:ring-blue-400"
                        >
                        <span class="ml-3 text-gray-700 font-semibold">Enable Maintenance Mode</span>
                    </label>
                    <p class="text-sm text-gray-500 mt-2 ml-9">When enabled, visitors will see the maintenance page. Admin access will still work.</p>
                </div>
                
                <div class="mb-4">
                    <label for="maintenance_message" class="block text-gray-700 font-semibold mb-2">Maintenance Message</label>
                    <textarea 
                        id="maintenance_message" 
                        name="maintenance_message" 
                        rows="5"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="We are currently performing scheduled maintenance. Please check back soon!"
                    ><?php echo htmlspecialchars($system['maintenance_message'] ?? 'We are currently performing scheduled maintenance. Please check back soon!'); ?></textarea>
                    <p class="text-sm text-gray-500 mt-1">This message will be displayed to visitors during maintenance</p>
                </div>
                
                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Note:</strong> The maintenance page will be shown to all visitors except administrators. You can still access the admin panel.
                    </p>
                </div>
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
            >
                <i class="fas fa-save mr-2"></i>Save Settings
            </button>
        </form>
    </div>
</body>
</html>
