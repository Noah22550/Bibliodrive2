 <?php 
    include 'config.php';
<<<<<<< HEAD
    if(!isset($_SESSION['mel'])){
        echo "<div class='container mt-4'><div class='alert alert-danger'>❌ Accès refusé. Veuillez vous connecter en tant qu'administrateur.</div></div>";
        include('inscription.php');
        exit();
    }
=======
     // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['mel'])) {
            echo "<div class='container mt-4'><div class='alert alert-warning'>⚠️ Vous devez être connecté pour ajouter un membre.</div></div>";
            include('inscription.php');
            exit();
        }
>>>>>>> bc07587db45ca10e11b64355e76176d0460337a6
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter un membre</title>
</head>
<body>
    <div class="container mt-4">
        <h2>Ajouter un nouveau membre</h2>
        <form method="post">
            <div class="mb-3">
                <label for="mel" class="form-label">Mel:</label>
                <input type="email" name="mel" class="form-control" id="mel" required>
            </div>
            <div class="mb-3">
                <label for="motdepasse" class="form-label">Mot de passe:</label>
                <input type="password" name="motdepasse" class="form-control" id="motdepasse" required>
            </div>
            <div class="mb-3">
                <label for="nom" class="form-label">Nom:</label>
                <input type="text" name="nom" class="form-control" id="nom" required>
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prenom:</label>
                <input type="text" name="prenom" class="form-control" id="prenom" required>
            </div>
            <div class="mb-3">
                <label for="adresse" class="form-label">Adresse:</label>
                <input name="adresse" class="form-control" id="adresse" required></input>
            </div>
            <div class="mb-3">
                <label for="ville" class="form-label">Ville:</label>
                <input type="text" name="ville" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="postal" class="form-label">code postale:</label>
                <input type="postal" name="postal" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter le membre</button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Préparation de la requête d'insertion
        $insertStmt = $connexion->prepare("INSERT INTO utilisateur (mel, motdepasse, nom, prenom, adresse, codepostal, ville, profil) VALUES (:mel, :motdepasse, :nom, :prenom, :adresse, :codepostal, :ville, 'membre')");
        
        // Récupération des valeurs du formulaire
        $mel = $_POST['mel'];
        $motdepasse = $_POST['motdepasse'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $adresse = $_POST['adresse'];
        $codepostal = $_POST['postal'];
        $ville = $_POST['ville'];
        
        // Liaison des paramètres
        $insertStmt->bindValue(':mel', $mel);
        $insertStmt->bindValue(':motdepasse', $motdepasse);
        $insertStmt->bindValue(':nom', $nom);
        $insertStmt->bindValue(':prenom', $prenom);
        $insertStmt->bindValue(':adresse', $adresse);
        $insertStmt->bindValue(':codepostal', $codepostal);
        $insertStmt->bindValue(':ville', $ville);
        
        // Exécution de la requête
        if ($insertStmt->execute()) {
            echo "<div class='container mt-4'><div class='alert alert-success'>Membre ajouté avec succès.</div></div>";
        } else {
            echo "<div class='container mt-4'><div class='alert alert-danger'>Erreur lors de l'ajout du membre.</div></div>";
        }
    }
    ?>
</body>