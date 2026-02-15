<?php
/**
 * System Health Check
 * Verifies all components are properly configured
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>System Health Check</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #002147; margin-bottom: 30px; }
        .check { display: flex; align-items: center; padding: 15px; margin: 10px 0; border-radius: 6px; }
        .check-pass { background: #d4edda; border-left: 4px solid #28a745; }
        .check-fail { background: #f8d7da; border-left: 4px solid #dc3545; }
        .check-warn { background: #fff3cd; border-left: 4px solid #ffc107; }
        .status-icon { font-size: 20px; margin-right: 15px; font-weight: bold; }
        .status-text { flex: 1; }
        .status-text strong { display: block; color: #333; margin-bottom: 3px; }
        .status-text span { color: #666; font-size: 14px; }
        .summary { margin-top: 30px; padding: 20px; background: #f9f9f9; border-radius: 6px; }
        .summary h2 { color: #002147; margin-bottom: 15px; }
        .next-steps { margin-top: 20px; color: #333; }
        .next-steps li { margin: 8px 0; margin-left: 20px; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; font-family: 'Courier New', monospace; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 System Health Check</h1>
        
        <?php
        $checks = [
            'passed' => 0,
            'failed' => 0,
            'warnings' => 0
        ];

        // Check 1: PHP Version
        $phpVersion = phpversion();
        $phpOk = version_compare($phpVersion, '7.4', '>=');
        if ($phpOk) {
            echo '<div class="check check-pass">
                <span class="status-icon">✓</span>
                <span class="status-text">
                    <strong>PHP Version</strong>
                    <span>PHP ' . $phpVersion . ' (Required: 7.4+)</span>
                </span>
            </div>';
            $checks['passed']++;
        } else {
            echo '<div class="check check-fail">
                <span class="status-icon">✗</span>
                <span class="status-text">
                    <strong>PHP Version</strong>
                    <span>PHP ' . $phpVersion . ' (Required: 7.4+)</span>
                </span>
            </div>';
            $checks['failed']++;
        }

        // Check 2: cURL Extension
        $curlOk = extension_loaded('curl');
        if ($curlOk) {
            echo '<div class="check check-pass">
                <span class="status-icon">✓</span>
                <span class="status-text">
                    <strong>cURL Extension</strong>
                    <span>Enabled - Required for Supabase API calls</span>
                </span>
            </div>';
            $checks['passed']++;
        } else {
            echo '<div class="check check-fail">
                <span class="status-icon">✗</span>
                <span class="status-text">
                    <strong>cURL Extension</strong>
                    <span>NOT ENABLED - Required for Supabase API calls. Enable in php.ini</span>
                </span>
            </div>';
            $checks['failed']++;
        }

        // Check 3: JSON Extension
        $jsonOk = extension_loaded('json');
        if ($jsonOk) {
            echo '<div class="check check-pass">
                <span class="status-icon">✓</span>
                <span class="status-text">
                    <strong>JSON Extension</strong>
                    <span>Enabled - Required for API responses</span>
                </span>
            </div>';
            $checks['passed']++;
        } else {
            echo '<div class="check check-fail">
                <span class="status-icon">✗</span>
                <span class="status-text">
                    <strong>JSON Extension</strong>
                    <span>NOT ENABLED - Required for API responses</span>
                </span>
            </div>';
            $checks['failed']++;
        }

        // Check 4: .env file
        $envExists = file_exists(__DIR__ . '/.env');
        if ($envExists) {
            echo '<div class="check check-pass">
                <span class="status-icon">✓</span>
                <span class="status-text">
                    <strong>.env File</strong>
                    <span>Found - Configuration file is in place</span>
                </span>
            </div>';
            $checks['passed']++;
        } else {
            echo '<div class="check check-fail">
                <span class="status-icon">✗</span>
                <span class="status-text">
                    <strong>.env File</strong>
                    <span>NOT FOUND - Create from .env.example and add your credentials</span>
                </span>
            </div>';
            $checks['failed']++;
        }

        // Check 5: config.php readable
        $configOk = file_exists(__DIR__ . '/config.php');
        if ($configOk) {
            echo '<div class="check check-pass">
                <span class="status-icon">✓</span>
                <span class="status-text">
                    <strong>Configuration File</strong>
                    <span>config.php - Supabase database configuration loaded</span>
                </span>
            </div>';
            $checks['passed']++;
        } else {
            echo '<div class="check check-fail">
                <span class="status-icon">✗</span>
                <span class="status-text">
                    <strong>Configuration File</strong>
                    <span>config.php - NOT FOUND</span>
                </span>
            </div>';
            $checks['failed']++;
        }

        // Check 6: DB Helpers
        $helpersOk = file_exists(__DIR__ . '/db_helpers.php');
        if ($helpersOk) {
            echo '<div class="check check-pass">
                <span class="status-icon">✓</span>
                <span class="status-text">
                    <strong>Database Helpers</strong>
                    <span>db_helpers.php - Helper functions available</span>
                </span>
            </div>';
            $checks['passed']++;
        } else {
            echo '<div class="check check-warn">
                <span class="status-icon">⚠</span>
                <span class="status-text">
                    <strong>Database Helpers</strong>
                    <span>db_helpers.php - Optional but recommended</span>
                </span>
            </div>';
            $checks['warnings']++;
        }

        // Check 7: Session Support
        if (function_exists('session_start')) {
            echo '<div class="check check-pass">
                <span class="status-icon">✓</span>
                <span class="status-text">
                    <strong>Session Support</strong>
                    <span>PHP Sessions enabled - User authentication will work</span>
                </span>
            </div>';
            $checks['passed']++;
        } else {
            echo '<div class="check check-fail">
                <span class="status-icon">✗</span>
                <span class="status-text">
                    <strong>Session Support</strong>
                    <span>PHP Sessions NOT available - User authentication will fail</span>
                </span>
            </div>';
            $checks['failed']++;
        }

        // Try actual Supabase connection
        if ($envExists && $configOk) {
            require __DIR__ . '/config.php';
            echo '<hr style="margin: 20px 0; border: none; border-top: 1px solid #ddd;">';
            
            try {
                $testResult = $db->select('users');
                echo '<div class="check check-pass">
                    <span class="status-icon">✓</span>
                    <span class="status-text">
                        <strong>Supabase Connection</strong>
                        <span>Successfully connected to Supabase! Database is ready.</span>
                    </span>
                </div>';
                $checks['passed']++;
            } catch (Exception $e) {
                echo '<div class="check check-fail">
                    <span class="status-icon">✗</span>
                    <span class="status-text">
                        <strong>Supabase Connection</strong>
                        <span>Error: ' . htmlspecialchars(substr($e->getMessage(), 0, 100)) . '</span>
                    </span>
                </div>';
                $checks['failed']++;
            }
        }
        ?>

        <div class="summary">
            <h2>Summary</h2>
            <p>
                <strong>Passed:</strong> <span style="color: #28a745; font-size: 18px; font-weight: bold;"><?php echo $checks['passed']; ?></span>
                <strong style="margin-left: 20px;">Failed:</strong> <span style="color: #dc3545; font-size: 18px; font-weight: bold;"><?php echo $checks['failed']; ?></span>
                <strong style="margin-left: 20px;">Warnings:</strong> <span style="color: #ffc107; font-size: 18px; font-weight: bold;"><?php echo $checks['warnings']; ?></span>
            </p>

            <?php if ($checks['failed'] === 0): ?>
                <div style="margin-top: 20px; padding: 15px; background: #d4edda; border-radius: 6px; color: #155724;">
                    <strong>✅ All Systems Go!</strong><br>
                    Your Supabase integration is ready. You can now:
                    <ul class="next-steps">
                        <li>Go to <code>login.php</code> to register your first admin user</li>
                        <li>Create database tables using the <code>setup.sql</code> script</li>
                        <li>Start using the application</li>
                    </ul>
                </div>
            <?php else: ?>
                <div style="margin-top: 20px; padding: 15px; background: #f8d7da; border-radius: 6px; color: #721c24;">
                    <strong>⚠️ Issues Detected</strong><br>
                    Please fix the failed checks above before proceeding:
                    <ul class="next-steps">
                        <li>Enable required PHP extensions in <code>php.ini</code></li>
                        <li>Create <code>.env</code> file with Supabase credentials</li>
                        <li>Check file permissions and configurations</li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <div style="margin-top: 30px; padding: 20px; background: #f9f9f9; border-radius: 6px;">
            <h3 style="color: #002147; margin-bottom: 10px;">📖 Documentation</h3>
            <ul class="next-steps">
                <li><a href="QUICKSTART.md" style="color: #002147;">Quick Start Guide</a> - Get started in 5 minutes</li>
                <li><a href="SUPABASE_SETUP.md" style="color: #002147;">Detailed Setup Guide</a> - Complete setup instructions</li>
                <li><a href="test_supabase.php" style="color: #002147;">Connection Test</a> - Verify your Supabase connection</li>
            </ul>
        </div>
    </div>
</body>
</html>
