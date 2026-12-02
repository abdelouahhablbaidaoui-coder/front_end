<?php

 

header("Content-Type: application/json; charset=UTF-8");

 

require_once "database.php";

 

$method = $_SERVER["REQUEST_METHOD"];

 

switch ($method) {

 

    // =========================

    // GET

    // =========================

    case "GET":

 

        $stmt = $pdo->query(

            "SELECT * FROM produit ORDER BY reference DESC"

        );

 

        $produit = $stmt->fetchAll(PDO::FETCH_ASSOC);

 

        echo json_encode($produit);

 

        break;

 

 

    // =========================
// POST
// =========================
case "POST":
    $data = json_decode(file_get_contents("php://input"), true);

    if (
        empty($data["reference"]) ||
        empty($data["libelle"]) ||
        empty($data["quantite"]) ||
        empty($data["prix_u"]) ||
        empty($data["id_categ"])
    ) {
        http_response_code(400);
        echo json_encode(["error" => "Tous les champs sont obligatoires"]);
        exit;
    }

    $sql = "INSERT INTO produit (reference, libelle, quantite, prix_u, photo, id_categ) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    
    // CORRECTION ICI : Utilisation de $data[...] au lieu des variables indéfinies
    // Remarque : j'ai ajouté une vérification pour la photo au cas où elle ne serait pas envoyée
    $stmt->execute([
        $data["reference"],
        $data["libelle"],
        $data["quantite"],
        $data["prix_u"],
        $data["photo"] ?? null, 
        $data["id_categ"]
    ]);

    echo json_encode([
        "message" => "produit ajouté avec succès",
        "id" => $pdo->lastInsertId()
    ]);
    break;

 

 

    // =========================
// PUT
// =========================
case "PUT":
    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data["reference"])) {
        http_response_code(400);
        echo json_encode(["error" => "reference obligatoire"]);
        exit;
    }

    $sql = "UPDATE produit
            SET libelle = ?,
                quantite = ?,
                prix_u = ?,
                id_categ = ? 
            WHERE reference = ?";

    $stmt = $pdo->prepare($sql);

    // CORRECTION ICI : Utilisation de $data[...] dans le même ordre que les '?' de la requête SQL
    $stmt->execute([
        $data["libelle"],
        $data["quantite"],
        $data["prix_u"],
        $data["id_categ"],
        $data["reference"]
    ]);

    echo json_encode([
        "message" => "produit modifié avec succès"
    ]);
    break;

 

 

    // =========================

    // DELETE

    // =========================

    case "DELETE":

 

        $data = json_decode(

            file_get_contents("php://input"),

            true

        );

 

        if (empty($data["reference"])) {

 

            http_response_code(400);

 

            echo json_encode([

                "error" => "reference obligatoire"

            ]);

 

            exit;

        }

 

        $stmt = $pdo->prepare(

            "DELETE FROM produit WHERE reference = ?"
        );

        

        $stmt->execute([

            $data["reference"]

        ]);

 

        echo json_encode([

            "message" => "produit supprimé avec succès"

        ]);

 

        break;

 

 

    // =========================

    // METHOD NOT ALLOWED

    // =========================

    default:

 

        http_response_code(405);

 

        echo json_encode([

            "error" => "Méthode HTTP non autorisée"

        ]);

 

        break;

}