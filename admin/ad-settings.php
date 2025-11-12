<?php
/**
 * ad-settings.php - Advertisement Management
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
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_ad'])) {
        $adId = intval($_POST['ad_id']);
        $db->execute("DELETE FROM custom_ads WHERE id = ?", [$adId]);
        $message = 'Ad deleted successfully!';
        $messageType = 'success';
    } elseif (isset($_POST['toggle_ad'])) {
        $adId = intval($_POST['ad_id']);
        $isEnabled = $_POST['is_enabled'] === '1' ? 'true' : 'false';
        $db->execute("UPDATE custom_ads SET is_enabled = $isEnabled WHERE id = ?", [$adId]);
        $message = 'Ad status updated successfully!';
        $messageType = 'success';
    } elseif (isset($_POST['add_ad'])) {
        $adType = $_POST['ad_type'];
        $contentUrl = trim($_POST['content_url']);
        
        if (isset($_FILES['ad_file']) && $_FILES['ad_file']['error'] === UPLOAD_ERR_OK) {
            $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'ogg'];
            $maxFileSize = 50 * 1024 * 1024;
            
            $tmpFile = $_FILES['ad_file']['tmp_name'];
            $fileSize = $_FILES['ad_file']['size'];
            $fileName = $_FILES['ad_file']['name'];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $detectedMimeType = finfo_file($finfo, $tmpFile);
            finfo_close($finfo);
            
            if (!in_array($ext, $allowedExtensions)) {
                $message = 'Invalid file type. Only images (JPG, PNG, GIF, WebP) and videos (MP4, WebM, OGG) are allowed.';
                $messageType = 'error';
            } elseif ($fileSize > $maxFileSize) {
                $message = 'File size exceeds 50MB limit.';
                $messageType = 'error';
            } elseif (!in_array($detectedMimeType, array_merge($allowedImageTypes, $allowedVideoTypes))) {
                $message = 'Invalid file content. File rejected for security reasons.';
                $messageType = 'error';
            } else {
                $uploadDir = UPLOAD_PATH . 'ads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $safeFilename = 'ad_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $targetPath = $uploadDir . $safeFilename;
                
                if (move_uploaded_file($tmpFile, $targetPath)) {
                    $contentUrl = '/uploads/ads/' . $safeFilename;
                } else {
                    $message = 'Failed to upload file';
                    $messageType = 'error';
                }
            }
        }
        
        if (!empty($contentUrl)) {
            $db->execute(
                "INSERT INTO custom_ads (ad_type, content_url, is_enabled) VALUES (?, ?, true)",
                [$adType, $contentUrl]
            );
            $message = 'Ad added successfully!';
            $messageType = 'success';
        } else {
            $message = 'Please provide content URL or upload a file';
            $messageType = 'error';
        }
    }
}

$ads = $db->fetchAll("SELECT * FROM custom_ads ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ad Settings - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <?php include 'includes/menu.php'; ?>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-ad mr-2"></i>Custom Ad Settings
        </h1>
        
        <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>">
            <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-plus-circle mr-2"></i>Add New Ad
                </h2>
                
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Ad Type</label>
                        <select name="ad_type" id="ad_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="toggleUploadOption()">
                            <option value="image">Image</option>
                            <option value="video">Video (MP4)</option>
                            <option value="gif">GIF</option>
                            <option value="youtube">YouTube Embed</option>
                            <option value="facebook">Facebook Embed</option>
                            <option value="gdrive">Google Drive Embed</option>
                        </select>
                    </div>
                    
                    <div id="file_upload_section">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-upload mr-2"></i>Upload File (Optional)
                        </label>
                        <input 
                            type="file" 
                            name="ad_file" 
                            id="ad_file"
                            accept="image/*,video/*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-info-circle"></i> 
                            Upload images (JPG, PNG, GIF) or videos (MP4, WebM)
                        </p>
                    </div>
                    
                    <div class="text-center text-gray-500 font-semibold">
                        - OR -
                    </div>
                    
                    <div id="url_input_section">
                        <label class="block text-gray-700 font-semibold mb-2">Content URL / Embed Code</label>
                        <textarea 
                            name="content_url" 
                            id="content_url"
                            rows="4" 
                            placeholder="Enter direct URL for images/videos/GIFs or embed iframe code for YouTube/Facebook/Google Drive"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        ></textarea>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-info-circle"></i> 
                            For images/videos: Direct URL (e.g., https://example.com/image.jpg)<br>
                            For embeds: Full iframe code or embed URL
                        </p>
                    </div>
                    
                    <button 
                        type="submit" 
                        name="add_ad" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition"
                    >
                        <i class="fas fa-plus mr-2"></i>Add Ad
                    </button>
                </form>
                
                <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h3 class="font-semibold text-blue-900 mb-2">
                        <i class="fas fa-lightbulb mr-2"></i>Quick Guide
                    </h3>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li><strong>Image/GIF/Video:</strong> Upload file OR paste direct media URL</li>
                        <li><strong>YouTube:</strong> Paste embed URL or iframe code</li>
                        <li><strong>Facebook:</strong> Paste Facebook embed code</li>
                        <li><strong>Google Drive:</strong> Share link with "Anyone with link" access</li>
                    </ul>
                </div>
            </div>
            
            <script>
            function toggleUploadOption() {
                const adType = document.getElementById('ad_type').value;
                const fileUploadSection = document.getElementById('file_upload_section');
                
                if (adType === 'image' || adType === 'video' || adType === 'gif') {
                    fileUploadSection.style.display = 'block';
                } else {
                    fileUploadSection.style.display = 'none';
                    document.getElementById('ad_file').value = '';
                }
            }
            
            toggleUploadOption();
            </script>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-list mr-2"></i>Active Ads
                </h2>
                
                <?php if (empty($ads)): ?>
                <div class="text-center py-12 text-gray-400">
                    <i class="fas fa-ad text-6xl mb-4"></i>
                    <p>No ads created yet</p>
                </div>
                <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($ads as $ad): ?>
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full <?php 
                                        echo $ad['ad_type'] === 'image' ? 'bg-blue-100 text-blue-800' :
                                             ($ad['ad_type'] === 'video' ? 'bg-purple-100 text-purple-800' :
                                             ($ad['ad_type'] === 'gif' ? 'bg-pink-100 text-pink-800' :
                                             ($ad['ad_type'] === 'youtube' ? 'bg-red-100 text-red-800' :
                                             ($ad['ad_type'] === 'facebook' ? 'bg-indigo-100 text-indigo-800' : 
                                             'bg-green-100 text-green-800'))));
                                    ?>">
                                        <i class="fas fa-<?php 
                                            echo $ad['ad_type'] === 'image' ? 'image' :
                                                 ($ad['ad_type'] === 'video' ? 'video' :
                                                 ($ad['ad_type'] === 'gif' ? 'file-image' :
                                                 ($ad['ad_type'] === 'youtube' ? 'youtube' :
                                                 ($ad['ad_type'] === 'facebook' ? 'facebook' : 'cloud'))));
                                        ?> mr-1"></i>
                                        <?php echo strtoupper($ad['ad_type']); ?>
                                    </span>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo $ad['is_enabled'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                        <i class="fas fa-circle text-xs mr-1"></i>
                                        <?php echo $ad['is_enabled'] ? 'Active' : 'Disabled'; ?>
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 break-all">
                                    <?php echo htmlspecialchars(substr($ad['content_url'], 0, 100)) . (strlen($ad['content_url']) > 100 ? '...' : ''); ?>
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Created: <?php echo date('M d, Y H:i', strtotime($ad['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex space-x-2 mt-3">
                            <form method="POST" class="flex-1">
                                <input type="hidden" name="ad_id" value="<?php echo $ad['id']; ?>">
                                <input type="hidden" name="is_enabled" value="<?php echo $ad['is_enabled'] ? '0' : '1'; ?>">
                                <button 
                                    type="submit" 
                                    name="toggle_ad" 
                                    class="w-full px-3 py-2 text-sm font-semibold rounded-lg transition <?php echo $ad['is_enabled'] ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-green-100 text-green-700 hover:bg-green-200'; ?>"
                                >
                                    <i class="fas fa-<?php echo $ad['is_enabled'] ? 'pause' : 'play'; ?> mr-1"></i>
                                    <?php echo $ad['is_enabled'] ? 'Disable' : 'Enable'; ?>
                                </button>
                            </form>
                            
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this ad?');">
                                <input type="hidden" name="ad_id" value="<?php echo $ad['id']; ?>">
                                <button 
                                    type="submit" 
                                    name="delete_ad" 
                                    class="px-4 py-2 text-sm font-semibold bg-red-100 text-red-700 hover:bg-red-200 rounded-lg transition"
                                >
                                    <i class="fas fa-trash mr-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-eye mr-2"></i>Ad Display Info
            </h2>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-700 mb-2">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    Active ads will be displayed on the <strong>frontend homepage</strong> above the "How It Works" section.
                </p>
                <p class="text-gray-700 mb-2">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    Only <strong>enabled ads</strong> will be shown to visitors.
                </p>
                <p class="text-gray-700">
                    <i class="fas fa-random text-purple-500 mr-2"></i>
                    If multiple ads are enabled, they will be displayed one by one.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
