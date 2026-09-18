<?php

session_start();
if (!isset($_SESSION['admin_nom'])) {
    header("Location: Authentification.php");
    exit;
}

require_once 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $reference = $_POST['reference'];
    $libelle = $_POST['libelle'];
    $quantite = $_POST['quantite'];
    $prix_u = $_POST['prix_u'];
    $id_categ = $_POST['id_categ']; 

    $nom_photo = ""; // initialise le nom de la photo
    if (isset($_FILES['photo'])) {
        
        // On sécurise le nom du fichier avec basename() 
        $nom_photo = basename($_FILES['photo']['name']);
    
        $chemin_destination = './images/' . $nom_photo;
    
        move_uploaded_file($_FILES['photo']['tmp_name'], $chemin_destination);
    }

    // insertion dans la base de donnees
    try {
        $sql = "INSERT INTO produit (reference, libelle, quantite, prix_u, photo, id_categ) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$reference, $libelle, $quantite, $prix_u, $nom_photo, $id_categ]);

        // redirection vers le tableau de bord
        header("Location: Tablebord.php");
        exit;

    } catch (PDOException $e) {
        die("Erreur lors de l'insertion : " . $e->getMessage());
    }
}

try {
    $sql2 = "SELECT * FROM categorie";
    $stmt_categ = $conn->query($sql2);
    $categorie = $stmt_categ->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo("Erreur lors de recupration : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Insérer un produit - GESMED</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow p-4">
                    <h3 class="text-center mb-4 text-primary">Insérer un produit pharmaceutique</h3>

                    <form action="Inserermed.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">RÉFÉRENCE</label>
                                <input type="text" name="reference" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">LIBELLÉ</label>
                                <input type="text" name="libelle" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">QUANTITÉ</label>
                                <input type="number" name="quantite" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PRIX UNITAIRE</label>
                                <input type="number" step="0.01" name="prix_u" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">CATÉGORIE</label>
                            <select name="id_categ" class="form-select" required>
                                <option value="">Choisir une catégorie...</option>
                                <?php foreach($categorie as $cat) { ?>
                                    <option value="<?php echo htmlspecialchars($cat['id_categorie']); ?>">
                                        <?php echo htmlspecialchars($cat['libelle']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">PHOTO</label>
                            <input type="file" name="photo" class="form-control">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">INSÉRER</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>