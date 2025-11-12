<?php
/**
 * site-settings.php - Website Settings and Customization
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
    $settings = [
        'site_name' => $_POST['site_name'] ?? '',
        'site_description' => $_POST['site_description'] ?? '',
        'header_color' => $_POST['header_color'] ?? '#000000',
        'footer_color' => $_POST['footer_color'] ?? '#000000',
        'body_color' => $_POST['body_color'] ?? '#1a1a2e',
        'primary_color' => $_POST['primary_color'] ?? '#3b82f6',
        'secondary_color' => $_POST['secondary_color'] ?? '#1e40af',
        'font_color' => $_POST['font_color'] ?? '#ffffff'
    ];
    
    if (isset($_FILES['site_favicon']) && $_FILES['site_favicon']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['site_favicon']['name'], PATHINFO_EXTENSION);
        $filename = 'favicon_' . time() . '.' . $ext;
        $targetPath = UPLOAD_PATH . 'favicons/' . $filename;
        
        if (move_uploaded_file($_FILES['site_favicon']['tmp_name'], $targetPath)) {
            $settings['site_favicon'] = '/uploads/favicons/' . $filename;
        }
    }
    
    if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . time() . '.' . $ext;
        $targetPath = UPLOAD_PATH . 'logos/' . $filename;
        
        if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $targetPath)) {
            $settings['site_logo'] = '/uploads/logos/' . $filename;
        }
    }
    
    foreach ($settings as $key => $value) {
        $db->execute(
            "INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) 
             ON DUPLICATE KEY UPDATE setting_value = ?",
            [$key, $value, $value]
        );
    }
    
    $success = 'Site settings updated successfully!';
}

$currentSettings = $db->fetchAll("SELECT setting_key, setting_value FROM site_settings");
$site = [];
foreach ($currentSettings as $setting) {
    $site[$setting['setting_key']] = $setting['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <?php include 'includes/menu.php'; ?>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-cog mr-2"></i>Site Settings
        </h1>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data" class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-info-circle mr-2"></i>Basic Information
                </h3>
                
                <div class="mb-4">
                    <label for="site_name" class="block text-gray-700 font-semibold mb-2">Site Name</label>
                    <input 
                        type="text" 
                        id="site_name" 
                        name="site_name" 
                        value="<?php echo htmlspecialchars($site['site_name'] ?? 'X Video Downloader'); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="X Video Downloader"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="site_description" class="block text-gray-700 font-semibold mb-2">Site Description</label>
                    <textarea 
                        id="site_description" 
                        name="site_description" 
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="The fastest and most reliable X/Twitter video downloader"
                    ><?php echo htmlspecialchars($site['site_description'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-image mr-2"></i>Branding
                </h3>
                
                <div class="mb-4">
                    <label for="site_favicon" class="block text-gray-700 font-semibold mb-2">Favicon</label>
                    <?php if (!empty($site['site_favicon'])): ?>
                    <div class="mb-2">
                        <img src="<?php echo htmlspecialchars($site['site_favicon']); ?>" alt="Current Favicon" class="w-16 h-16 object-contain border rounded">
                    </div>
                    <?php endif; ?>
                    <input 
                        type="file" 
                        id="site_favicon" 
                        name="site_favicon" 
                        accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    >
                    <p class="text-sm text-gray-500 mt-1">Upload a favicon (16x16 or 32x32 pixels recommended)</p>
                </div>
                
                <div class="mb-4">
                    <label for="site_logo" class="block text-gray-700 font-semibold mb-2">Site Logo</label>
                    <?php if (!empty($site['site_logo'])): ?>
                    <div class="mb-2">
                        <img src="<?php echo htmlspecialchars($site['site_logo']); ?>" alt="Current Logo" class="h-20 object-contain border rounded">
                    </div>
                    <?php endif; ?>
                    <input 
                        type="file" 
                        id="site_logo" 
                        name="site_logo" 
                        accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    >
                    <p class="text-sm text-gray-500 mt-1">Upload a logo for your site</p>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-palette mr-2"></i>Color Customization
                </h3>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="header_color" class="block text-gray-700 font-semibold mb-2">Header Color</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="color" 
                                id="header_color" 
                                name="header_color" 
                                value="<?php echo htmlspecialchars($site['header_color'] ?? '#000000'); ?>"
                                class="w-16 h-10 border border-gray-300 rounded cursor-pointer"
                            >
                            <input 
                                type="text" 
                                value="<?php echo htmlspecialchars($site['header_color'] ?? '#000000'); ?>"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                                readonly
                                id="header_color_text"
                            >
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="footer_color" class="block text-gray-700 font-semibold mb-2">Footer Color</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="color" 
                                id="footer_color" 
                                name="footer_color" 
                                value="<?php echo htmlspecialchars($site['footer_color'] ?? '#000000'); ?>"
                                class="w-16 h-10 border border-gray-300 rounded cursor-pointer"
                            >
                            <input 
                                type="text" 
                                value="<?php echo htmlspecialchars($site['footer_color'] ?? '#000000'); ?>"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                                readonly
                                id="footer_color_text"
                            >
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="body_color" class="block text-gray-700 font-semibold mb-2">Body Background Color</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="color" 
                                id="body_color" 
                                name="body_color" 
                                value="<?php echo htmlspecialchars($site['body_color'] ?? '#1a1a2e'); ?>"
                                class="w-16 h-10 border border-gray-300 rounded cursor-pointer"
                            >
                            <input 
                                type="text" 
                                value="<?php echo htmlspecialchars($site['body_color'] ?? '#1a1a2e'); ?>"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                                readonly
                                id="body_color_text"
                            >
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="primary_color" class="block text-gray-700 font-semibold mb-2">Primary Color</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="color" 
                                id="primary_color" 
                                name="primary_color" 
                                value="<?php echo htmlspecialchars($site['primary_color'] ?? '#3b82f6'); ?>"
                                class="w-16 h-10 border border-gray-300 rounded cursor-pointer"
                            >
                            <input 
                                type="text" 
                                value="<?php echo htmlspecialchars($site['primary_color'] ?? '#3b82f6'); ?>"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                                readonly
                                id="primary_color_text"
                            >
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="secondary_color" class="block text-gray-700 font-semibold mb-2">Secondary Color</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="color" 
                                id="secondary_color" 
                                name="secondary_color" 
                                value="<?php echo htmlspecialchars($site['secondary_color'] ?? '#1e40af'); ?>"
                                class="w-16 h-10 border border-gray-300 rounded cursor-pointer"
                            >
                            <input 
                                type="text" 
                                value="<?php echo htmlspecialchars($site['secondary_color'] ?? '#1e40af'); ?>"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                                readonly
                                id="secondary_color_text"
                            >
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="font_color" class="block text-gray-700 font-semibold mb-2">Font Color</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="color" 
                                id="font_color" 
                                name="font_color" 
                                value="<?php echo htmlspecialchars($site['font_color'] ?? '#ffffff'); ?>"
                                class="w-16 h-10 border border-gray-300 rounded cursor-pointer"
                            >
                            <input 
                                type="text" 
                                value="<?php echo htmlspecialchars($site['font_color'] ?? '#ffffff'); ?>"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                                readonly
                                id="font_color_text"
                            >
                        </div>
                    </div>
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
    
    <script>
        const colorInputs = ['header_color', 'footer_color', 'body_color', 'primary_color', 'secondary_color', 'font_color'];
        
        colorInputs.forEach(colorId => {
            const colorPicker = document.getElementById(colorId);
            const colorText = document.getElementById(colorId + '_text');
            
            if (colorPicker && colorText) {
                colorPicker.addEventListener('input', function() {
                    colorText.value = this.value;
                });
                
                colorText.addEventListener('input', function() {
                    if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                        colorPicker.value = this.value;
                    }
                });
            }
        });
    </script>
</body>
</html>
