<?php
/**
 * Supabase Connection Test
 * Use this file to verify your Supabase connection is working
 */

require 'config.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Supabase Connection Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { background: #f0f0f0; padding: 10px; margin: 10px 0; border-radius: 4px; }
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Supabase Connection Test</h1>
    
    <div class="info">
        <h3>Configuration Status</h3>
        <p><strong>Supabase URL:</strong> <?php echo SUPABASE_URL; ?></p>
        <p><strong>API Key Status:</strong> 
            <span class="<?php echo !empty(SUPABASE_ANON_KEY) ? 'success' : 'error'; ?>">
                <?php echo !empty(SUPABASE_ANON_KEY) ? '✓ Loaded' : '✗ Missing'; ?>
            </span>
        </p>
    </div>

    <h3>Testing Connection...</h3>
    
    <?php
    if (empty(SUPABASE_URL) || empty(SUPABASE_ANON_KEY)) {
        echo '<p class="error">✗ Configuration Error: Check your .env file</p>';
    } else {
        try {
            // Test 1: Check system requirements
            echo '<h4>Test 1: System Requirements</h4>';
            if (function_exists('curl_init')) {
                echo '<p class="success">✓ cURL is enabled</p>';
            } else {
                echo '<p class="error">✗ cURL is not enabled. Enable curl extension in php.ini</p>';
            }
            
            // Test 2: Try to connect
            echo '<h4>Test 2: Supabase Connection</h4>';
            
            // Get a simple table to test the connection
            // This will try to fetch from 'users' table - adjust if your table name is different
            $testTable = 'users'; // Change this if your first table has a different name
            
            try {
                $result = $db->select($testTable);
                echo '<p class="success">✓ Connected to Supabase successfully!</p>';
                echo '<p>Table: <strong>' . $testTable . '</strong></p>';
                echo '<p>Records found: <strong>' . count($result) . '</strong></p>';
                
                if (count($result) > 0) {
                    echo '<h4>Sample Data:</h4>';
                    echo '<pre>' . json_encode($result[0], JSON_PRETTY_PRINT) . '</pre>';
                }
            } catch (Exception $e) {
                echo '<p class="error">Connection test failed:</p>';
                echo '<p><strong>Error:</strong> ' . $e->getMessage() . '</p>';
                echo '<p><strong>Possible causes:</strong></p>';
                echo '<ul>';
                echo '<li>Table "' . $testTable . '" does not exist</li>';
                echo '<li>Invalid Supabase credentials in .env file</li>';
                echo '<li>Internet connection issue</li>';
                echo '<li>CORS settings in Supabase</li>';
                echo '</ul>';
            }
            
        } catch (Exception $e) {
            echo '<p class="error">Error: ' . $e->getMessage() . '</p>';
        }
    }
    ?>

    <h3>Next Steps</h3>
    <ol>
        <li>If the test passes: Your Supabase integration is ready!</li>
        <li>If it fails: Check your .env file with your actual Supabase credentials</li>
        <li>See <strong>SUPABASE_SETUP.md</strong> for detailed setup instructions</li>
    </ol>

    <h3>Quick Example Usage</h3>
    <pre><code>&lt;?php
require 'config.php';

// Get all users
$users = $db->select('users');

// Get a specific user
$user = $db->select('users', ['id' => 1]);

// Insert a new record
$newUser = [
    'email' => 'user@example.com',
    'password' => password_hash('password123', PASSWORD_DEFAULT),
    'full_name' => 'John Doe'
];
$db->insert('users', $newUser);

// Update a record
$db->update('users', ['full_name' => 'Jane Doe'], ['id' => 1]);

// Delete a record
$db->delete('users', ['id' => 1]);
?&gt;</code></pre>
</body>
</html>
