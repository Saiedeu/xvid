<?php
/**
 * popup-settings.php - Popup Notification Settings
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
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $popupEnabled = isset($_POST['popup_enabled']) ? '1' : '0';
    $popupTitle = $_POST['popup_title'] ?? '';
    $popupMessage = $_POST['popup_message'] ?? '';
    $popupButtonText = $_POST['popup_button_text'] ?? 'Close';
    $popupButtonUrl = $_POST['popup_button_url'] ?? '';
    $popupType = $_POST['popup_type'] ?? 'message';
    $popupImageUrl = $_POST['popup_image_url'] ?? '';
    
    if (isset($_FILES['popup_image']) && $_FILES['popup_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['popup_image']['name'], PATHINFO_EXTENSION);
        $filename = 'popup_' . time() . '.' . $ext;
        $targetPath = UPLOAD_PATH . 'popups/';
        
        if (!is_dir($targetPath)) {
            mkdir($targetPath, 0755, true);
        }
        
        if (move_uploaded_file($_FILES['popup_image']['tmp_name'], $targetPath . $filename)) {
            $popupImageUrl = '/uploads/popups/' . $filename;
        }
    }
    
    $settings = [
        'popup_enabled' => $popupEnabled,
        'popup_title' => $popupTitle,
        'popup_message' => $popupMessage,
        'popup_button_text' => $popupButtonText,
        'popup_button_url' => $popupButtonUrl,
        'popup_type' => $popupType,
        'popup_image_url' => $popupImageUrl
    ];
    
    foreach ($settings as $key => $value) {
        $db->execute(
            "INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) 
             ON DUPLICATE KEY UPDATE setting_value = ?",
            [$key, $value, $value]
        );
    }
    
    $success = 'Popup settings updated successfully!';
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
    <title>Popup Settings - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-wrap -mx-2 mb-8">
            <div class="w-full md:w-1/6 px-2 mb-4">
                <a href="dashboard.php" class="block bg-gray-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                    <i class="fas fa-chart-line mr-2"></i>Dashboard
                </a>
            </div>
            <div class="w-full md:w-1/6 px-2 mb-4">
                <a href="site-settings.php" class="block bg-gray-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                    <i class="fas fa-cog mr-2"></i>Site Settings
                </a>
            </div>
            <div class="w-full md:w-1/6 px-2 mb-4">
                <a href="seo-settings.php" class="block bg-gray-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                    <i class="fas fa-search mr-2"></i>SEO
                </a>
            </div>
            <div class="w-full md:w-1/6 px-2 mb-4">
                <a href="popup-settings.php" class="block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                    <i class="fas fa-window-restore mr-2"></i>Popup
                </a>
            </div>
            <div class="w-full md:w-1/6 px-2 mb-4">
                <a href="maintenance.php" class="block bg-gray-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                    <i class="fas fa-tools mr-2"></i>Maintenance
                </a>
            </div>
            <div class="w-full md:w-1/6 px-2 mb-4">
                <a href="/" target="_blank" class="block bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                    <i class="fas fa-globe mr-2"></i>View Site
                </a>
            </div>
        </div>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-window-restore mr-2"></i>Popup Settings
        </h1>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data" class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-toggle-on mr-2"></i>Popup Control
                </h3>
                
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="popup_enabled" 
                            <?php echo ($system['popup_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>
                            class="form-checkbox h-6 w-6 text-blue-600 rounded focus:ring-2 focus:ring-blue-400"
                        >
                        <span class="ml-3 text-gray-700 font-semibold">Enable Popup</span>
                    </label>
                    <p class="text-sm text-gray-500 mt-2 ml-9">When enabled, the popup will appear for visitors</p>
                </div>
                
                <div class="mb-4">
                    <label for="popup_type" class="block text-gray-700 font-semibold mb-2">Popup Type</label>
                    <select 
                        id="popup_type" 
                        name="popup_type"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    >
                        <option value="message" <?php echo ($system['popup_type'] ?? 'message') === 'message' ? 'selected' : ''; ?>>Message Only</option>
                        <option value="image" <?php echo ($system['popup_type'] ?? 'message') === 'image' ? 'selected' : ''; ?>>Image Only</option>
                        <option value="both" <?php echo ($system['popup_type'] ?? 'message') === 'both' ? 'selected' : ''; ?>>Message + Image</option>
                    </select>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-align-left mr-2"></i>Popup Content
                </h3>
                
                <div class="mb-4">
                    <label for="popup_title" class="block text-gray-700 font-semibold mb-2">Popup Title</label>
                    <input 
                        type="text" 
                        id="popup_title" 
                        name="popup_title" 
                        value="<?php echo htmlspecialchars($system['popup_title'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Welcome to our site!"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="popup_message" class="block text-gray-700 font-semibold mb-2">Popup Message</label>
                    <textarea 
                        id="popup_message" 
                        name="popup_message" 
                        rows="5"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Enter your popup message here..."
                    ><?php echo htmlspecialchars($system['popup_message'] ?? ''); ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="popup_image" class="block text-gray-700 font-semibold mb-2">Popup Image</label>
                    <?php if (!empty($system['popup_image_url'])): ?>
                    <div class="mb-2">
                        <img src="<?php echo htmlspecialchars($system['popup_image_url']); ?>" alt="Current Popup Image" class="max-w-xs border rounded">
                    </div>
                    <?php endif; ?>
                    <input 
                        type="file" 
                        id="popup_image" 
                        name="popup_image" 
                        accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    >
                    <p class="text-sm text-gray-500 mt-1">Upload an image for the popup</p>
                </div>
                
                <div class="mb-4">
                    <label for="popup_button_text" class="block text-gray-700 font-semibold mb-2">Button Text</label>
                    <input 
                        type="text" 
                        id="popup_button_text" 
                        name="popup_button_text" 
                        value="<?php echo htmlspecialchars($system['popup_button_text'] ?? 'Close'); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Close"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="popup_button_url" class="block text-gray-700 font-semibold mb-2">Button URL (Optional)</label>
                    <input 
                        type="text" 
                        id="popup_button_url" 
                        name="popup_button_url" 
                        value="<?php echo htmlspecialchars($system['popup_button_url'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="https://example.com"
                    >
                    <p class="text-sm text-gray-500 mt-1">Leave empty to just close the popup</p>
                </div>
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
            >
                <i class="fas fa-save mr-2"></i>Save Popup Settings
            </button>
        </form>
    </div>
</body>
</html>
