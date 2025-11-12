<?php
require_once __DIR__ . '/db.php';

$db = getDB();

if (!$db->isConnected()) {
    die("Error: Database connection failed. Cannot initialize database.\n");
}

$conn = $db->getConnection();

$tables = [
    "CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS downloads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tweet_url VARCHAR(500) NOT NULL,
        tweet_id VARCHAR(50),
        video_url TEXT,
        thumbnail_url TEXT,
        ip_address VARCHAR(45),
        user_agent TEXT,
        country VARCHAR(100),
        device_type VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_tweet_id (tweet_id),
        INDEX idx_created_at (created_at),
        INDEX idx_ip (ip_address)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS visitors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ip_address VARCHAR(45),
        user_agent TEXT,
        country VARCHAR(100),
        device_type VARCHAR(50),
        referrer TEXT,
        visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_visited_at (visited_at),
        INDEX idx_ip (ip_address)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS seo_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS system_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS site_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS custom_ads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ad_type ENUM('image', 'video', 'gif', 'youtube', 'facebook', 'gdrive') NOT NULL,
        content_url TEXT NOT NULL,
        is_enabled TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_enabled_created (is_enabled, created_at),
        INDEX idx_ad_type (ad_type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($tables as $sql) {
    try {
        $conn->exec($sql);
    } catch(PDOException $e) {
        error_log("Table Creation Error: " . $e->getMessage());
        echo "Warning: Could not create table - " . $e->getMessage() . "\n";
    }
}

$checkAdmin = $db->fetch("SELECT COUNT(*) as count FROM admin_users WHERE username = ?", [ADMIN_USERNAME]);
$adminExists = $checkAdmin && $checkAdmin['count'] > 0;

if (!$adminExists) {
    $db->execute(
        "INSERT INTO admin_users (username, password_hash, email) VALUES (?, ?, ?)",
        [ADMIN_USERNAME, ADMIN_PASSWORD_HASH, 'admin@xvd.com']
    );
    echo "Admin user created successfully.\n";
}

$defaultSeoSettings = [
    'meta_title' => 'Download Twitter Videos Online – Free HD X Video Downloader',
    'meta_description' => 'Easily download videos from X (Twitter) in HD quality. Fast, secure, and free. Paste your X video link and get instant download access.',
    'meta_keywords' => 'twitter video downloader, x downloader, free twitter mp4 download, save twitter videos hd, download from x',
    'og_title' => 'X/Twitter Video Downloader - Fast & Free',
    'og_description' => 'Download Twitter/X videos in HD quality. Simple, fast, and completely free.',
    'og_image' => '/assets/images/og-image.jpg',
    'google_analytics' => '',
    'google_search_console' => '',
    'bing_webmaster' => '',
    'google_adsense' => '',
    'facebook_pixel' => '',
    'favicon' => '/assets/images/favicon.ico'
];

foreach ($defaultSeoSettings as $key => $value) {
    $existing = $db->fetch("SELECT id FROM seo_settings WHERE setting_key = ?", [$key]);
    if (!$existing) {
        $db->execute(
            "INSERT INTO seo_settings (setting_key, setting_value) VALUES (?, ?)",
            [$key, $value]
        );
    }
}

$defaultSystemSettings = [
    'maintenance_mode' => '0',
    'maintenance_message' => 'We are currently performing scheduled maintenance. Please check back soon!',
    'rate_limit' => '100',
    'rate_limit_period' => '3600',
    'custom_css' => '',
    'sitemap_enabled' => '1',
    'sitemap_last_generated' => ''
];

foreach ($defaultSystemSettings as $key => $value) {
    $existing = $db->fetch("SELECT id FROM system_settings WHERE setting_key = ?", [$key]);
    if (!$existing) {
        $db->execute(
            "INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?)",
            [$key, $value]
        );
    }
}

$defaultSiteSettings = [
    'site_name' => 'X Video Downloader',
    'site_description' => 'The fastest and most reliable X/Twitter video downloader. Download videos in HD quality for free.',
    'site_logo' => '',
    'site_favicon' => '/assets/images/favicon.ico'
];

foreach ($defaultSiteSettings as $key => $value) {
    $existing = $db->fetch("SELECT id FROM site_settings WHERE setting_key = ?", [$key]);
    if (!$existing) {
        $db->execute(
            "INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)",
            [$key, $value]
        );
    }
}

$adsCount = $db->fetch("SELECT COUNT(*) as count FROM custom_ads");
if ($adsCount && $adsCount['count'] == 0) {
    $testYoutubeAd = '<iframe width="560" height="315" src="https://www.youtube.com/embed/anwf_Qnsy6o?si=hKprM-KtLDltRXfi" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';
    
    $db->execute(
        "INSERT INTO custom_ads (ad_type, content_url, is_enabled) VALUES (?, ?, ?)",
        ['youtube', $testYoutubeAd, 1]
    );
    echo "Test YouTube ad added successfully.\n";
}

echo "Database initialized successfully!\n";
?>
