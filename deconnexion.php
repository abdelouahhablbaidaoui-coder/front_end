<?php
session_start();
$_SESSION = [];
session_destroy();

// redirection vers la page de connexion
header("Location: authentifier.php");
exit;
?>