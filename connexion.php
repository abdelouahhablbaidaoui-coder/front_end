<?php 
$servername = "localhost" ;
$user = "root" ;
$modpass = "root";
$dbname = "gestionmed_v2";

try {
    $conn = new pdo("mysql:server= $servername;dbname=$dbname",$user,$modpass) ;
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfuly ! <br>" ;
} catch (PDOException $e){
    echo "Connexion failed : ".$e->getMessage() ."<br>";
}

?>