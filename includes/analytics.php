<?php
/**
 * analytics.php - Analytics and Tracking System
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/db.php';

class Analytics {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function trackVisitor() {
        if (!$this->db->isConnected()) return;
        
        $ipAddress = $this->getClientIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $deviceType = $this->getDeviceType($userAgent);
        $country = $this->getCountry($ipAddress);
        $referrer = $_SERVER['HTTP_REFERER'] ?? 'direct';
        
        $this->db->execute(
            "INSERT INTO visitors (ip_address, user_agent, country, device_type, referrer) 
             VALUES (?, ?, ?, ?, ?)",
            [$ipAddress, $userAgent, $country, $deviceType, $referrer]
        );
    }
    
    public function trackDownload($tweetUrl, $tweetId, $videoUrl = null, $thumbnailUrl = null) {
        if (!$this->db->isConnected()) return;
        
        $ipAddress = $this->getClientIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $deviceType = $this->getDeviceType($userAgent);
        $country = $this->getCountry($ipAddress);
        
        $this->db->execute(
            "INSERT INTO downloads (tweet_url, tweet_id, video_url, thumbnail_url, ip_address, user_agent, country, device_type) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$tweetUrl, $tweetId, $videoUrl, $thumbnailUrl, $ipAddress, $userAgent, $country, $deviceType]
        );
    }
    
    public function getTotalDownloads() {
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM downloads");
        return $result['total'] ?? 0;
    }
    
    public function getTotalVisitors() {
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM visitors");
        return $result['total'] ?? 0;
    }
    
    public function getDownloadsToday() {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as total FROM downloads WHERE DATE(created_at) = CURDATE()"
        );
        return $result['total'] ?? 0;
    }
    
    public function getDownloadsThisWeek() {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as total FROM downloads WHERE YEARWEEK(created_at) = YEARWEEK(NOW())"
        );
        return $result['total'] ?? 0;
    }
    
    public function getDownloadsThisMonth() {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as total FROM downloads WHERE YEAR(created_at) = YEAR(NOW()) AND MONTH(created_at) = MONTH(NOW())"
        );
        return $result['total'] ?? 0;
    }
    
    public function getTopCountries($limit = 5) {
        return $this->db->fetchAll(
            "SELECT country, COUNT(*) as count FROM downloads WHERE country IS NOT NULL GROUP BY country ORDER BY count DESC LIMIT ?",
            [$limit]
        );
    }
    
    public function getDeviceStats() {
        return $this->db->fetchAll(
            "SELECT device_type, COUNT(*) as count FROM downloads GROUP BY device_type ORDER BY count DESC"
        );
    }
    
    public function getDownloadsByDay($days = 7) {
        return $this->db->fetchAll(
            "SELECT DATE(created_at) as date, COUNT(*) as count 
             FROM downloads 
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
             GROUP BY DATE(created_at) 
             ORDER BY date ASC",
            [$days]
        );
    }
    
    public function checkRateLimit($ipAddress) {
        $rateLimitSettings = $this->db->fetch("SELECT setting_value FROM system_settings WHERE setting_key = 'rate_limit'");
        $rateLimit = $rateLimitSettings['setting_value'] ?? 100;
        
        $periodSettings = $this->db->fetch("SELECT setting_value FROM system_settings WHERE setting_key = 'rate_limit_period'");
        $period = $periodSettings['setting_value'] ?? 3600;
        
        $result = $this->db->fetch(
            "SELECT COUNT(*) as count FROM downloads WHERE ip_address = ? AND created_at >= DATE_SUB(NOW(), INTERVAL ? SECOND)",
            [$ipAddress, $period]
        );
        
        return ($result['count'] ?? 0) < $rateLimit;
    }
    
    public function getClientIP() {
        $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return '0.0.0.0';
    }
    
    private function getDeviceType($userAgent) {
        if (preg_match('/(mobile|android|iphone|ipad|tablet)/i', $userAgent)) {
            return 'Mobile';
        }
        return 'Desktop';
    }
    
    private function getCountry($ip) {
        if ($ip === '0.0.0.0' || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return 'Unknown';
        }
        
        $geoData = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country");
        if ($geoData) {
            $data = json_decode($geoData, true);
            return $data['country'] ?? 'Unknown';
        }
        
        return 'Unknown';
    }
}
?>
