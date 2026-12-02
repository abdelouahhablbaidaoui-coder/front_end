<?php
session_start();
require_once 'connexion.php';

// Sécurité : vérifier que l'admin est connecté
if (!isset($_SESSION['admin_nom'])) {
    exit;
}

$recherche = isset($_GET['q']) ? $_GET['q'] : '';

try {
    if (trim($recherche) === '') {
        // Si la barre est vide, on récupère tout comme d'habitude
        $sql = "SELECT p.reference, p.libelle AS nom_produit, p.quantite, p.prix_u, p.photo, c.libelle AS nom_categorie 
                FROM produit p 
                JOIN categorie c ON p.id_categ = c.id_categorie";
        $stmt = $conn->query($sql);
    } else {
        // Si on cherche un mot, on filtre avec LIKE
        $sql = "SELECT p.reference, p.libelle AS nom_produit, p.quantite, p.prix_u, p.photo, c.libelle AS nom_categorie 
                FROM produit p 
                JOIN categorie c ON p.id_categ = c.id_categorie
                WHERE p.libelle LIKE :recherche 
                   OR p.reference LIKE :recherche 
                   OR c.libelle LIKE :recherche";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['recherche' => '%' . $recherche . '%']);
    }
    
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($produits) {
        foreach ($produits as $prod) {
            // Génération de la ligne (identique à votre code d'origine)
            ?>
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
            <?php
        }
    } else {
        // Message si rien n'est trouvé
        echo "<tr><td colspan='7' class='text-center text-danger fw-bold'>Aucun résultat trouvé pour cette recherche.</td></tr>";
    }

} catch (PDOException $e) {
    echo "<tr><td colspan='7' class='text-center'>Erreur SQL : " . htmlspecialchars($e->getMessage()) . "</td></tr>";
}
?>