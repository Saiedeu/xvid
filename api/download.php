<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/analytics.php';

class TwitterVideoExtractor {
    
    private $debugInfo = [];
    private $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36';
    
    public function extractVideo($tweetUrl) {
        $tweetId = $this->extractTweetId($tweetUrl);
        if (!$tweetId) {
            return ['status' => 'error', 'message' => 'Invalid Twitter/X URL format'];
        }
        
        $this->debugInfo[] = "Tweet ID: $tweetId";
        
        $result = $this->tryFxTwitter($tweetId, $tweetUrl);
        if ($result['success']) {
            return $this->formatResponse($tweetId, $tweetUrl, $result['data']);
        }
        
        $result = $this->tryVxTwitter($tweetId, $tweetUrl);
        if ($result['success']) {
            return $this->formatResponse($tweetId, $tweetUrl, $result['data']);
        }
        
        $result = $this->trySyndicationAPI($tweetId);
        if ($result['success']) {
            return $this->formatResponse($tweetId, $tweetUrl, $result['data']);
        }
        
        return [
            'status' => 'error',
            'message' => 'Could not extract video. The tweet may not contain video or is protected.',
            'tweet_id' => $tweetId,
            'debug_info' => $this->debugInfo
        ];
    }
    
    private function extractTweetId($url) {
        $patterns = [
            '/(?:twitter\.com|x\.com)\/(?:\w+)\/status\/(\d+)/i',
            '/(?:twitter\.com|x\.com)\/i\/web\/status\/(\d+)/i',
            '/^(\d+)$/'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }
        return null;
    }
    
    private function tryFxTwitter($tweetId, $tweetUrl) {
        $this->debugInfo[] = "Method 1: FxTwitter API";
        
        $fxUrl = str_replace(['twitter.com', 'x.com'], 'api.fxtwitter.com', $tweetUrl);
        
        $response = $this->makeRequest($fxUrl, [
            'Accept: application/json',
            'User-Agent: ' . $this->userAgent
        ]);
        
        if ($response['success']) {
            $data = json_decode($response['content'], true);
            
            if ($data && isset($data['tweet']['media']['videos'])) {
                $allVideos = [];
                $thumbnails = [];
                
                foreach ($data['tweet']['media']['videos'] as $index => $video) {
                    if (isset($video['url'])) {
                        $allVideos[] = $video['url'];
                        if (isset($video['thumbnail_url'])) {
                            $thumbnails[$index] = $video['thumbnail_url'];
                        }
                    }
                }
                
                if (!empty($allVideos)) {
                    $thumbnail = $data['tweet']['media']['photos'][0]['url'] ?? 
                                 $data['tweet']['media']['videos'][0]['thumbnail_url'] ?? 
                                 $thumbnails[0] ?? null;
                    
                    $authorInfo = [
                        'name' => $data['tweet']['author']['name'] ?? 'Unknown',
                        'username' => $data['tweet']['author']['screen_name'] ?? 'unknown',
                        'avatar' => $data['tweet']['author']['avatar_url'] ?? null
                    ];
                    
                    $tweetText = $data['tweet']['text'] ?? '';
                    
                    $this->debugInfo[] = "✓ FxTwitter: Found " . count($allVideos) . " video(s)";
                    return [
                        'success' => true, 
                        'data' => [
                            'videos' => $allVideos, 
                            'thumbnail' => $thumbnail,
                            'thumbnails' => array_values($thumbnails),
                            'author' => $authorInfo,
                            'text' => $tweetText
                        ]
                    ];
                }
            }
        }
        
        $this->debugInfo[] = "✗ FxTwitter: Failed";
        return ['success' => false];
    }
    
    private function tryVxTwitter($tweetId, $tweetUrl) {
        $this->debugInfo[] = "Method 2: VxTwitter API";
        
        $vxUrl = str_replace(['twitter.com', 'x.com'], 'api.vxtwitter.com', $tweetUrl);
        
        $response = $this->makeRequest($vxUrl, [
            'Accept: application/json',
            'User-Agent: ' . $this->userAgent
        ]);
        
        if ($response['success']) {
            $data = json_decode($response['content'], true);
            
            if ($data && isset($data['media_extended'])) {
                $videos = [];
                $thumbnails = [];
                
                foreach ($data['media_extended'] as $media) {
                    if (isset($media['type']) && $media['type'] === 'video' && isset($media['url'])) {
                        $videos[] = $media['url'];
                        if (isset($media['thumbnail_url'])) {
                            $thumbnails[] = $media['thumbnail_url'];
                        }
                    }
                }
                
                if (!empty($videos)) {
                    $thumbnail = $data['media_extended'][0]['thumbnail_url'] ?? null;
                    
                    $authorInfo = [
                        'name' => $data['user_name'] ?? 'Unknown',
                        'username' => $data['user_screen_name'] ?? 'unknown',
                        'avatar' => $data['user_profile_image_url'] ?? null
                    ];
                    
                    $tweetText = $data['text'] ?? '';
                    
                    $this->debugInfo[] = "✓ VxTwitter: Found " . count($videos) . " video(s)";
                    return [
                        'success' => true, 
                        'data' => [
                            'videos' => $videos, 
                            'thumbnail' => $thumbnail,
                            'thumbnails' => $thumbnails,
                            'author' => $authorInfo,
                            'text' => $tweetText
                        ]
                    ];
                }
            }
        }
        
        $this->debugInfo[] = "✗ VxTwitter: Failed";
        return ['success' => false];
    }
    
    private function trySyndicationAPI($tweetId) {
        $this->debugInfo[] = "Method 3: Syndication API";
        
        $url = "https://cdn.syndication.twimg.com/tweet-result?id=$tweetId&lang=en&token=a";
        
        $response = $this->makeRequest($url, [
            'Accept: application/json',
            'Origin: https://platform.twitter.com',
            'Referer: https://platform.twitter.com/'
        ]);
        
        if ($response['success']) {
            $data = json_decode($response['content'], true);
            
            if ($data && isset($data['mediaDetails'])) {
                $videos = [];
                $thumbnails = [];
                
                foreach ($data['mediaDetails'] as $media) {
                    if (isset($media['video_info']['variants'])) {
                        foreach ($media['video_info']['variants'] as $variant) {
                            if (isset($variant['url']) && strpos($variant['url'], '.mp4') !== false) {
                                $videos[] = $variant['url'];
                            }
                        }
                    }
                    
                    if (isset($media['media_url_https'])) {
                        $thumbnails[] = $media['media_url_https'];
                    }
                }
                
                if (!empty($videos)) {
                    $this->debugInfo[] = "✓ Syndication: Found " . count($videos) . " video(s)";
                    return [
                        'success' => true, 
                        'data' => [
                            'videos' => $videos, 
                            'thumbnail' => $thumbnails[0] ?? null,
                            'thumbnails' => $thumbnails
                        ]
                    ];
                }
            }
        }
        
        $this->debugInfo[] = "✗ Syndication: Failed";
        return ['success' => false];
    }
    
    private function makeRequest($url, $headers = []) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_ENCODING => 'gzip, deflate',
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1
        ]);
        
        $content = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        return [
            'success' => ($content !== false && empty($error) && $httpCode >= 200 && $httpCode < 400),
            'content' => $content,
            'http_code' => $httpCode
        ];
    }
    
    private function formatResponse($tweetId, $tweetUrl, $data) {
        $videos = array_unique($data['videos']);
        
        if (empty($videos)) {
            return [
                'status' => 'error',
                'message' => 'No valid video URLs extracted',
                'tweet_id' => $tweetId,
                'debug_info' => $this->debugInfo
            ];
        }
        
        $groupedVideos = $this->groupVideosBySource($videos);
        
        $allVideoData = [];
        foreach ($groupedVideos as $index => $videoGroup) {
            usort($videoGroup, function($a, $b) {
                preg_match('/\/(\d+)x(\d+)\//', $a, $ma);
                preg_match('/\/(\d+)x(\d+)\//', $b, $mb);
                
                $qa = isset($ma[1]) ? (int)$ma[1] * (int)$ma[2] : 0;
                $qb = isset($mb[1]) ? (int)$mb[1] * (int)$mb[2] : 0;
                
                return $qb - $qa;
            });
            
            $thumbnail = null;
            if (isset($data['thumbnails']) && isset($data['thumbnails'][$index])) {
                $thumbnail = $data['thumbnails'][$index];
            } elseif ($index === 0 && isset($data['thumbnail'])) {
                $thumbnail = $data['thumbnail'];
            }
            
            $allVideoData[] = [
                'video_urls' => array_values($videoGroup),
                'highest_quality' => $videoGroup[0],
                'thumbnail' => $thumbnail
            ];
        }
        
        usort($videos, function($a, $b) {
            preg_match('/\/(\d+)x(\d+)\//', $a, $ma);
            preg_match('/\/(\d+)x(\d+)\//', $b, $mb);
            
            $qa = isset($ma[1]) ? (int)$ma[1] * (int)$ma[2] : 0;
            $qb = isset($mb[1]) ? (int)$mb[1] * (int)$mb[2] : 0;
            
            return $qb - $qa;
        });
        
        return [
            'status' => 'success',
            'tweet_id' => $tweetId,
            'tweet_url' => $tweetUrl,
            'video_urls' => array_values($videos),
            'highest_quality' => $videos[0],
            'thumbnail' => $data['thumbnail'] ?? null,
            'author' => $data['author'] ?? null,
            'text' => $data['text'] ?? null,
            'total_variants' => count($videos),
            'videos' => $allVideoData,
            'total_videos' => count($allVideoData),
            'extracted_at' => date('Y-m-d H:i:s')
        ];
    }
    
    private function groupVideosBySource($videos) {
        $groups = [];
        $processed = [];
        
        foreach ($videos as $video) {
            if (in_array($video, $processed)) {
                continue;
            }
            
            preg_match('/\/([^\/]+)\/(vid|pl)\/(\d+)x(\d+)\//', $video, $matches);
            $basePattern = isset($matches[1]) ? $matches[1] : md5($video);
            
            $group = [$video];
            $processed[] = $video;
            
            foreach ($videos as $otherVideo) {
                if ($video === $otherVideo || in_array($otherVideo, $processed)) {
                    continue;
                }
                
                if (strpos($otherVideo, $basePattern) !== false) {
                    $group[] = $otherVideo;
                    $processed[] = $otherVideo;
                }
            }
            
            $groups[] = $group;
        }
        
        return $groups;
    }
}

try {
    if (!isset($_GET['url']) || empty(trim($_GET['url']))) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Missing required parameter: url',
            'usage' => 'GET /api/download.php?url={TWITTER_URL}'
        ], JSON_PRETTY_PRINT);
        exit;
    }
    
    $analytics = new Analytics();
    
    if (!$analytics->checkRateLimit($analytics->getClientIP())) {
        http_response_code(429);
        echo json_encode([
            'status' => 'error',
            'message' => 'Rate limit exceeded. Please try again later.'
        ], JSON_PRETTY_PRINT);
        exit;
    }
    
    $tweetUrl = trim($_GET['url']);
    
    if (!preg_match('/(twitter\.com|x\.com)/i', $tweetUrl)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid URL. Must be a Twitter or X URL.'
        ], JSON_PRETTY_PRINT);
        exit;
    }
    
    $extractor = new TwitterVideoExtractor();
    $result = $extractor->extractVideo($tweetUrl);
    
    if ($result['status'] === 'success') {
        $analytics->trackDownload(
            $tweetUrl, 
            $result['tweet_id'], 
            $result['highest_quality'] ?? null, 
            $result['thumbnail'] ?? null
        );
    }
    
    http_response_code($result['status'] === 'success' ? 200 : 404);
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Internal server error'
    ], JSON_PRETTY_PRINT);
}
?>
