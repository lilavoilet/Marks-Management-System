<?php
/**
 * Supabase Configuration File
 * Loads environment variables and sets up Supabase connection via REST API
 */

// Load environment variables from .env file
function loadEnv($filePath = __DIR__ . '/.env') {
    if (!file_exists($filePath)) {
        die("Error: .env file not found. Please create .env file with Supabase credentials.");
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            putenv("$key=$value");
        }
    }
}

// Load .env file
loadEnv();

// Supabase Configuration
define('SUPABASE_URL', getenv('SUPABASE_URL'));
define('SUPABASE_ANON_KEY', getenv('SUPABASE_ANON_KEY'));
define('SUPABASE_SERVICE_KEY', getenv('SUPABASE_SERVICE_KEY'));

// Database table names
define('DB_USERS_TABLE', getenv('DB_USERS_TABLE') ?: 'users');
define('DB_MARKS_TABLE', getenv('DB_MARKS_TABLE') ?: 'marks');
define('DB_STUDENTS_TABLE', getenv('DB_STUDENTS_TABLE') ?: 'students');

// Validate Supabase configuration
if (empty(SUPABASE_URL) || empty(SUPABASE_ANON_KEY)) {
    die("Error: Supabase configuration incomplete. Please check your .env file.");
}

// Start session
session_start();

/**
 * Supabase REST API Helper Class
 * Handles all Supabase database operations
 */
class SupabaseDB {
    private $url;
    private $anonKey;
    private $serviceKey;
    
    public function __construct($url, $anonKey, $serviceKey = null) {
        $this->url = rtrim($url, '/');
        $this->anonKey = $anonKey;
        $this->serviceKey = $serviceKey;
    }
    
    /**
     * Make a REST API request to Supabase
     */
    private function request($method, $endpoint, $data = null, $useServiceKey = false) {
        $url = $this->url . '/rest/v1/' . $endpoint;
        
        $headers = [
            'apikey: ' . ($useServiceKey ? $this->serviceKey : $this->anonKey),
            'Authorization: Bearer ' . ($useServiceKey ? $this->serviceKey : $this->anonKey),
            'Content-Type: application/json',
            'Prefer: return=representation'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new Exception("cURL Error: " . $error);
        }
        
        if ($httpCode >= 400) {
            throw new Exception("Supabase API Error ($httpCode): " . $response);
        }
        
        return json_decode($response, true);
    }
    
    /**
     * SELECT - Fetch records from a table
     */
    public function select($table, $conditions = [], $columns = '*') {
        $endpoint = $table;
        if (!empty($columns) && $columns !== '*') {
            $endpoint .= '?select=' . urlencode($columns);
        }
        
        // Add condition filters
        if (!empty($conditions)) {
            $sep = strpos($endpoint, '?') !== false ? '&' : '?';
            foreach ($conditions as $key => $value) {
                $endpoint .= $sep . urlencode($key) . '=eq.' . urlencode($value);
                $sep = '&';
            }
        }
        
        return $this->request('GET', $endpoint);
    }
    
    /**
     * INSERT - Add a new record
     */
    public function insert($table, $data) {
        return $this->request('POST', $table, $data);
    }
    
    /**
     * UPDATE - Modify existing records
     */
    public function update($table, $data, $conditions) {
        $endpoint = $table;
        $sep = '?';
        foreach ($conditions as $key => $value) {
            $endpoint .= $sep . urlencode($key) . '=eq.' . urlencode($value);
            $sep = '&';
        }
        
        return $this->request('PATCH', $endpoint, $data);
    }
    
    /**
     * DELETE - Remove records
     */
    public function delete($table, $conditions) {
        $endpoint = $table;
        $sep = '?';
        foreach ($conditions as $key => $value) {
            $endpoint .= $sep . urlencode($key) . '=eq.' . urlencode($value);
            $sep = '&';
        }
        
        return $this->request('DELETE', $endpoint);
    }
    
    /**
     * Note: Raw SQL queries are NOT supported by Supabase REST API
     * Use select(), insert(), update(), delete() methods instead
     * For aggregations, fetch all records and process in PHP
     */
}

// Initialize Supabase connection
$db = new SupabaseDB(SUPABASE_URL, SUPABASE_ANON_KEY, SUPABASE_SERVICE_KEY);

// For backward compatibility, create old-style connection variables
$conn = $db;
?>