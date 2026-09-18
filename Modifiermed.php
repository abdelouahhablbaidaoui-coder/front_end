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

    try {
        
        if (isset($_FILES['photo'])) {
            // si on a une nouvelle image
            $nom_photo = basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], './images/' . $nom_photo);

            // On met a jous les donnees 
            $sql = "UPDATE produit SET libelle = ?, quantite = ?, prix_u = ?, photo = ?, id_categ = ? WHERE reference = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$libelle, $quantite, $prix_u, $nom_photo, $id_categ, $reference]);

        } else {
            // si on n'a pas de nouvelle image
            $sql = "UPDATE produit SET libelle = ?, quantite = ?, prix_u = ?, id_categ = ? WHERE reference = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$libelle, $quantite, $prix_u, $id_categ, $reference]);
        }

        header("Location: Tablebord.php");
        exit;

    } catch (PDOException $e) {
        die("Erreur lors de la modification : " . $e->getMessage());
    }
}

// recuperation du produit a modifier

if (isset($_GET['ref'])) {
    $ref_produit = $_GET['ref'];
    
    $stmt_prod = $conn->prepare("SELECT * FROM produit WHERE reference = ?");
    $stmt_prod->execute([$ref_produit]);
    $produit = $stmt_prod->fetch(PDO::FETCH_ASSOC);

    if (!$produit) {
        header("Location: Tablebord.php");
        exit;
    }
} else {
    
    header("Location: Tablebord.php");
    exit;
}

// Récupération des catégories pour la liste déroulante
$stmt_categ = $conn->query("SELECT * FROM categorie");
$categories = $stmt_categ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit - GESMED</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow p-4">
                    <h3 class="text-center mb-4 text-primary">Modifier un produit pharmaceutique</h3>

                    <form action="Modifiermed.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">RÉFÉRENCE</label>
                                <input type="text" name="reference" class="form-control" value="<?php echo htmlspecialchars($produit['reference']); ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">LIBELLÉ</label>
                                <input type="text" name="libelle" class="form-control" value="<?php echo htmlspecialchars($produit['libelle']); ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">QUANTITÉ</label>
                                <input type="number" name="quantite" class="form-control" value="<?php echo htmlspecialchars($produit['quantite']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PRIX UNITAIRE</label>
                                <input type="number" step="0.01" name="prix_u" class="form-control" value="<?php echo htmlspecialchars($produit['prix_u']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">CATÉGORIE</label>
                            <select name="id_categ" class="form-select" required>
                                <?php foreach ($categories as $cat) : ?>
                                    <option value="<?php echo $cat['id_categorie']; ?>" 
                                        <?php if($cat['id_categorie'] == $produit['id_categ']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($cat['libelle']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">PHOTO (Laisser vide pour conserver l'actuelle)</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <?php if(!empty($produit['photo'])){ ?>
                                <small class="text-muted">Image actuelle : <?php echo htmlspecialchars($produit['photo']); ?></small>
                            <?php }; ?>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark">MODIFIER</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>