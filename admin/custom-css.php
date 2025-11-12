<?php
/**
 * custom-css.php - Custom CSS Editor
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
    $customCss = $_POST['custom_css'] ?? '';
    
    $db->execute(
        "INSERT INTO system_settings (setting_key, setting_value) VALUES ('custom_css', ?) 
         ON DUPLICATE KEY UPDATE setting_value = ?",
        [$customCss, $customCss]
    );
    
    $success = 'Custom CSS updated successfully!';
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
    <title>Custom CSS - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <?php include 'includes/menu.php'; ?>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-paint-brush mr-2"></i>Custom CSS
        </h1>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-code mr-2"></i>Custom Styling
                </h3>
                
                <div class="mb-4">
                    <label for="custom_css" class="block text-gray-700 font-semibold mb-2">CSS Code</label>
                    <textarea 
                        id="custom_css" 
                        name="custom_css" 
                        rows="20"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent font-mono text-sm"
                        placeholder="/* Add your custom CSS here */&#10;&#10;.custom-class {&#10;    color: #3b82f6;&#10;}"
                    ><?php echo htmlspecialchars($system['custom_css'] ?? ''); ?></textarea>
                    <p class="text-sm text-gray-500 mt-1">Add custom CSS to override or extend the default styles</p>
                </div>
                
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Tip:</strong> Your custom CSS will be loaded after all other stylesheets, so it will override existing styles.
                    </p>
                </div>
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
            >
                <i class="fas fa-save mr-2"></i>Save Custom CSS
            </button>
        </form>
    </div>
</body>
</html>
