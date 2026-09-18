<?php

session_start();
require_once 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = htmlspecialchars(trim($_POST['email']));
    $mot_passe = htmlspecialchars(trim($_POST['mot_passe'])); // pour eviter les attaques XSS

    if (empty($email) || empty($mot_passe)) {
        header("Location: Authentification.php?erreur=Les données d'authentification sont incorrects");
        exit;
    }

    // on peut aussi verifier l'email avec un rgex
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: Authentification.php?erreur=l'email est invalide");
        exit;
    }

    // comparaison du mot de passe avec le qui est stocke dans la base de donnees
    try {
        $sql = "SELECT * FROM compte WHERE email = ? AND mot_passe = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email, $mot_passe]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin) {
            // Creation de la session
            $_SESSION['admin_nom'] = $admin['nom'];
            $_SESSION['admin_prenom'] = $admin['prenom'];
            header("Location: Tablebord.php");
            exit;
            
        } else {
            header("Location: Authentification.php?erreur=Email ou mot de passe incorrect");
            exit;
        }

    } catch (PDOException $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - GESMED</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

    <header class="bg-primary text-white py-3 mb-5 shadow-sm">
        <h1 class="text-center m-0 fw-bold">GESMED</h1>
    </header>

    <div class="container">
        
        <div class="row justify-content-center mb-3">
            <div class="col-md-8 text-center">
                <?php 
                    // Gestion des messages d'erreur venant de l'URL
                    if (isset($_GET['erreur'])) {
                        echo '<div class="alert alert-danger fw-bold" role="alert">' . htmlspecialchars($_GET['erreur']) . '</div>';
                    }
                ?>
            </div>
        </div>

        <div class="row align-items-center justify-content-center">
            
            <div class="col-md-5 mb-4 text-center">
                <img src="./images_v2/meds.jpg" alt="Image de connexion" class="img-fluid rounded shadow-sm">
            </div>

            <div class="col-md-5 offset-md-1">
                <div class="card shadow p-4 border-0 rounded-3">
                    <h2 class="text-center mb-4 fw-bold">GESMED</h2>

                    <form action="authentifier.php" method="POST">
                    
                        <div class="mb-3">
                            <label for="email" class="form-label">Email :</label>
                            <input type="text" class="form-control form-control-lg" name="email" id="email" placeholder="Enter adresse mail valide" required>
                        </div>

                        <div class="mb-4">
                            <label for="pass" class="form-label">Mot de passe :</label>
                            <input type="password" class="form-control form-control-lg" name="mot_passe" id="pass" placeholder="Entrer mot de passe" required>
                        </div>

                        <div class="d-grid mb-3">
                            <input type="submit" value="S'authentifier" class="btn btn-primary btn-lg text-white">
                        </div>
                        
                        <div class="mt-2" style="font-size: 0.95rem;">
                            <span class="fw-bold">Vous avez pas un compte ?</span> 
                            <a href="#" class="text-danger text-decoration-underline fw-bold">S'inscrire</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>   
</body>
</html>