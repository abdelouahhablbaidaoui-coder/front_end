<?php

session_start();
require_once 'connexion.php';

if (!isset($_SESSION['admin_nom'])) {
    header("Location: Authentification.php");
    exit;
}

if (!isset($_SESSION['visites'])) {
    $_SESSION['visites'] = 1; // Premiere visite
} else {
    $_SESSION['visites']++;   // incrementation des visites 
}



try {

    $sql = "SELECT p.reference, p.libelle AS nom_produit, p.quantite, p.prix_u, p.photo, c.libelle AS nom_categorie 
            FROM produit p 
            JOIN categorie c ON p.id_categ = c.id_categorie";
    
    $stmt = $conn->query($sql);
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - GESMED</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex justify-content-between align-items-center bg-white p-3 shadow-sm mb-4">
        <h2 class="text-primary m-0 fw-bold">GESTION MED</h2>
        <a href="deconnexion.php" class="btn btn-danger">Se déconnecter</a>
    </div>

    <div class="container bg-white p-4 shadow rounded">
        
        <h3 class="mb-3 text-center">Table de Bord</h3>
        
        <h4 class="text-center mb-4">
            Bienvenue <?php echo htmlspecialchars($_SESSION['admin_nom'] . ' ' . $_SESSION['admin_prenom']); ?>
        </h4>
        
        <p class="text-muted fw-bold">Nombre de visites : <?php echo $_SESSION['visites']; ?></p>

        <div class="d-flex justify-content-between mb-3">
            <a href="Inserermed.php" class="btn btn-primary">Ajouter +</a>
            <input type="text" id="rechercheInput" class="form-control w-25" placeholder="Rechercher un produit...">
        </div>

        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-success"> <tr>
                    <th>Photo Produit</th>
                    <th>Référence Produit</th>
                    <th>Libellé Produit</th>
                    <th>Catégorie</th>
                    <th>Quantité en stock</th>
                    <th>Prix unitaire</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $prod) : ?>
                    <tr>
                        <td>
                            <?php if(!empty($prod['photo'])){ ?>
                                <img src="./images/<?php echo htmlspecialchars($prod['photo']); ?>" alt="Photo" style="width: 50px;">
                            <?php } ?>
                        </td>
                        <td><?php echo htmlspecialchars($prod['reference']); ?></td>
                        <td><?php echo htmlspecialchars($prod['nom_produit']); ?></td>
                        <td><?php echo htmlspecialchars($prod['nom_categorie']); ?></td>
                        <td><?php echo htmlspecialchars($prod['quantite']); ?></td>
                        <td><?php echo htmlspecialchars($prod['prix_u']); ?></td>
                        <td>
                            <a href="Modifiermed.php?ref=<?php echo $prod['reference']; ?>"><img src="./images_v2/btn_modifier.PNG" alt="Modifier" style="width: 24px; height:24px ;"></a>
                            <a href="Supprimermed.php?ref=<?php echo $prod['reference']; ?>" onclick="return confirm('Êtes-vous sûr supprimer ce produit ?');"><img src="./images_v2/btn_supprimer.PNG" alt="Supprimer" style="width: 24px; height:24px ;"></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
    <script>
        const rechercheInput = document.getElementById('rechercheInput');
        // Sélectionne automatiquement le corps de votre tableau existant sans modifier votre HTML
        const tbody = document.querySelector('table tbody'); 

        rechercheInput.addEventListener('input', function() {
            const query = this.value;
            
            // Envoi de la saisie vers le nouveau fichier PHP
            fetch(`recherche_ajax.php?q=${encodeURIComponent(query)}`)
                .then(response => response.text())
                .then(data => {
                    tbody.innerHTML = data;
                })
                .catch(error => console.error('Erreur:', error));
        });
    </script>
</body>
</html>