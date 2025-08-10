<?php
$host = 'localhost';
$dbname = 'proton_app';
$username = 'root';
$password = '';

$usePersistentConnection = false;

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    if ($usePersistentConnection) {
        $options[PDO::ATTR_PERSISTENT] = true;
    }

    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Unable to connect to the database. Please try again later.");
}
?>
