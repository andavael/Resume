<?php
$host = "localhost";   
$port = "5432";        
$dbname = "Resume";     
$user = "postgres";    
$password = "23-04485"; 

try {
    
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
//echo "Connected to the database successfully!";
} catch (PDOException $e) {
    echo "Error connecting to the database: " . $e->getMessage();
    exit;
}
?>
