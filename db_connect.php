<?php
$host = "localhost";
// $servername = "localhost";
// $username = "root";
// $password = ""; 
 $dbname = "renaissances";
$user = 'root';
$pass = '';

// $conn = new mysqli($servername, $username, $password, $dbname);

// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    session_start();
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>





