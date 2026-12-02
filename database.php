<?php
 
$servername = "localhost" ;
$user = "root" ;
$modpass = "root";
$dbname = "gestionmed_v2";
 
try {
 
    $pdo = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $user,
        $modpass
    );
 
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
 
} catch (PDOException $e) {
 
    http_response_code(500);
 
    echo json_encode([
        "error" => "Erreur de connexion à la base de données"
    ]);
 
    exit;
}