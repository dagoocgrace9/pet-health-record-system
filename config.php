<?php
// =============================================
// Database Configuration
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      
define('DB_PASS', 'KEITOMySQL@07');            
define('DB_NAME', 'pet_health_db');
define('APP_NAME', 'Pet Health Records');
define('BASE_URL', 'http://localhost/pet_health/'); 

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("<div style='font-family:sans-serif;color:red;padding:20px'>
        <strong>Database connection failed:</strong> " . $e->getMessage() . "
        <br><br>Please check your <code>config.php</code> credentials.
    </div>");
}
?>
