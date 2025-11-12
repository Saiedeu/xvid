<?php
/**
 * config.php - Application Configuration
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
define('DB_HOST', 'sql211.infinityfree.com');
define('DB_USER', 'if0_38847546');
define('DB_PASS', 'SubtitleSync');
define('DB_NAME', 'if0_38847546_XVD');

define('SITE_URL', 'https://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:5000'));
define('ADMIN_USERNAME', 'XVD');
define('ADMIN_PASSWORD_HASH', password_hash('Masum@10', PASSWORD_DEFAULT));

define('API_KEY', 'XvApImAssUmAhmED1997rfgD');

define('SESSION_TIMEOUT', 7200);

define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5242880);

ini_set('display_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('UTC');

session_start();
?>
