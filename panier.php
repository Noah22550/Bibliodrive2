<?php 
include 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['mel'])) {
    echo "Vous devez être connecté";
    include('inscription.php');
    exit();
}

// Ajouter un livre au panier
if (isset($_GET['emprunter'])) {
    $nolivre = $_GET['emprunter'];

    $requete = $connexion->prepare("
        SELECT livre.titre, auteur.nom, auteur.prenom
        FROM livre
        INNER JOIN auteur ON livre.noauteur = auteur.noauteur
        WHERE livre.nolivre = ?
    ");
    $requete->execute([$nolivre]);
    $livre = $requete->fetch(PDO::FETCH_OBJ);

    if ($livre) {
        $_SESSION['panier'][$nolivre] = $livre->titre . ' - ' . $livre->prenom . ' ' . $livre->nom;
    }
}

// Supprimer un livre du panier
if (isset($_GET['annuler'])) {
    unset($_SESSION['panier'][$_GET['annuler']]);
}

// Valider le panier
if (isset($_GET['valider']) && !empty($_SESSION['panier'])) {

    $requete = $connexion->prepare("
        INSERT INTO emprunter (mel, nolivre, dateemprunt)
        VALUES (?, ?, NOW())
    ");

    foreach ($_SESSION['panier'] as $nolivre => $info) {
        $requete->execute([$_SESSION['mel'], $nolivre]);
    }

    unset($_SESSION['panier']);
    $message = "✅ Emprunts validés !";
}

// Préparer l'affichage du panier
$affichage = "";
if (!empty($_SESSION['panier'])) {
    $affichage .= "<table class='table'><tr><th>Livre</th><th></th></tr>";
    foreach ($_SESSION['panier'] as $nolivre => $info) {
        $affichage .= "<tr><td>$info</td><td><a href='?annuler=$nolivre'>Annuler</a></td></tr>";
    }
    $affichage .= "</table><a href='?valider'>Valider le panier</a>";
} else {
    $affichage = "<p>Panier vide</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mon Panier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>  
    <div class="container mt-4">
        <div class="row">
            <div class="col-sm-9">
                <h2>Mon Panier</h2>
                
                <?php if (isset($message)) echo "<p>$message</p>"; ?>
                
                <?php echo $affichage; ?>
                
                <br><a href='recherchelivres.php'>Retour</a>
            </div>
            
            <div class="col-sm-3">
                <?php include('inscription.php'); ?>
            </div>
        </div>
    </div>
</body>
</html>