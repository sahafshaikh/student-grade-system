<?php
class RedisCache {
    private $redis;
    private $connected = false;
    
    public function __construct() {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        if (class_exists('Redis')) {
            try {
                $this->redis = new Redis();
                $this->redis->connect('127.0.0.1', 6379);
                $this->connected = true;
            } catch (Exception $e) {
                $this->connected = false;
                error_log("Redis connection failed: " . $e->getMessage());
            }
        }
    }
    
    public function isConnected() {
        return $this->connected;
    }
    
    public function get($key) {
        if (!$this->connected) {
            return $this->getFromSession($key);
        }
        
        try {
            $data = $this->redis->get($key);
            return $data ? json_decode($data, true) : false;
        } catch (Exception $e) {
            return $this->getFromSession($key);
        }
    }
    
    public function set($key, $value, $ttl = 3600) {
        if (!$this->connected) {
            return $this->setToSession($key, $value);
        }
        
        try {
            return $this->redis->setex($key, $ttl, json_encode($value));
        } catch (Exception $e) {
            return $this->setToSession($key, $value);
        }
    }
    
    public function delete($key) {
        if (!$this->connected) {
            return $this->deleteFromSession($key);
        }
        
        try {
            return $this->redis->del($key);
        } catch (Exception $e) {
            return $this->deleteFromSession($key);
        }
    }
    
    private function getFromSession($key) {
        return isset($_SESSION['cache'][$key]) ? $_SESSION['cache'][$key] : false;
    }
    
    private function setToSession($key, $value) {
        $_SESSION['cache'][$key] = $value;
        
        // Keep only last 50 entries
        if (isset($_SESSION['cache']) && count($_SESSION['cache']) > 50) {
            $_SESSION['cache'] = array_slice($_SESSION['cache'], -50, 50, true);
        }
        
        return true;
    }
    
    private function deleteFromSession($key) {
        unset($_SESSION['cache'][$key]);
        return true;
    }
}
?>
