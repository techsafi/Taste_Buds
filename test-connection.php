<?php
/**
 * Database Connection Test
 * Taste Buds Catering Management System
 * 
 * Run this script to verify the database connection is working correctly
 * Access via: http://localhost/Taste_Buds/test-connection.php
 * Delete this file after testing in production
 */

// Load configuration
require_once 'config/constants.php';
require_once 'config/database.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .success-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Database Connection Test</h1>
        
        <div class="alert alert-info">
            <strong>Note:</strong> This is a test page. Please delete <code>test-connection.php</code> after verification in production.
        </div>
        
        <h3 class="mt-4">Configuration Details</h3>
        <table class="table table-sm">
            <tr>
                <td><strong>Database Host:</strong></td>
                <td><?php echo htmlspecialchars(DB_HOST); ?></td>
            </tr>
            <tr>
                <td><strong>Database Name:</strong></td>
                <td><?php echo htmlspecialchars(DB_NAME); ?></td>
            </tr>
            <tr>
                <td><strong>Database User:</strong></td>
                <td><?php echo htmlspecialchars(DB_USER); ?></td>
            </tr>
            <tr>
                <td><strong>Database Port:</strong></td>
                <td><?php echo htmlspecialchars(DB_PORT); ?></td>
            </tr>
        </table>
        
        <h3 class="mt-4">Connection Status</h3>
        <?php
        try {
            // Test connection
            if ($pdo) {
                echo '<div class="alert alert-success">';
                echo '<span class="success-badge" style="background-color: #28a745; color: white;">✓ CONNECTED</span>';
                echo '<p class="mt-2">Successfully connected to database <strong>' . htmlspecialchars(DB_NAME) . '</strong></p>';
                echo '</div>';
                
                // Get table count
                $stmt = $pdo->query("SELECT COUNT(*) as table_count FROM information_schema.TABLES WHERE TABLE_SCHEMA = ?");
                $result = $stmt->fetch();
                $table_count = $result['table_count'] ?? 0;
                
                echo '<div class="alert alert-info">';
                echo '<strong>Database Tables:</strong> ' . $table_count . ' tables found';
                echo '</div>';
                
                // List all tables
                if ($table_count > 0) {
                    $stmt = $pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = '" . DB_NAME . "'");
                    $tables = $stmt->fetchAll();
                    
                    echo '<h4>Available Tables:</h4>';
                    echo '<ul>';
                    foreach ($tables as $table) {
                        echo '<li><code>' . htmlspecialchars($table['TABLE_NAME']) . '</code></li>';
                    }
                    echo '</ul>';
                }
            }
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">';
            echo '<span class="success-badge" style="background-color: #dc3545; color: white;">✗ FAILED</span>';
            echo '<p class="mt-2"><strong>Connection Error:</strong></p>';
            echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
            echo '</div>';
        }
        ?>
        
        <div class="alert alert-warning mt-4">
            <strong>Next Steps:</strong>
            <ol>
                <li>If connection is successful, you can proceed to set up the database schema</li>
                <li>Import the database schema from <code>database/taste_buds_db.sql</code></li>
                <li>Delete this test file after verification</li>
            </ol>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
