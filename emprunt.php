<?php 
    include 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Mes Emprunts</title>
</head>
    <body>
        <?php 
        
        // Vérifier que l'utilisateur est connecté
        if (!isset($_SESSION["inscription_completee"])) {
            header("Location: recherchelivres.php");
            exit;
        }
        ?>
        
        <div class="container mt-4">
            <div class="row">
                <div class="col-sm-9">
                    <h2>Mes emprunts en cours</h2>
                    
                    <?php
                    // Récupérer les emprunts en cours (pas encore rendus)
                    $sql = "SELECT livre.nolivre, livre.titre, auteur.nom, auteur.prenom, emprunter.dateemprunt 
                            FROM emprunter 
                            INNER JOIN livre ON emprunter.nolivre = livre.nolivre 
                            INNER JOIN auteur ON livre.noauteur = auteur.noauteur 
                            WHERE emprunter.mel = :mel 
                            AND emprunter.dateretour IS NULL
                            ORDER BY emprunter.dateemprunt DESC";
                    
                    $stmt = $connexion->prepare($sql);
                    $stmt->bindValue(":mel", $_SESSION['mel']);
                    $stmt->execute();
                    
                    $emprunts = $stmt->fetchAll(PDO::FETCH_OBJ);
                    
                    // Si l'utilisateur a des emprunts en cours
                    if (count($emprunts) > 0) {
                        
                        echo "<table class='table table-striped'>";
                        echo "<tr>";
                        echo "<th>Titre</th>";
                        echo "<th>Auteur</th>";
                        echo "<th>Date d'emprunt</th>";
                        echo "<th></th>";
                        echo "</tr>";
                        
                        // Afficher chaque emprunt
                        foreach ($emprunts as $emprunt) {
                            echo "<tr>";
                            echo "<td>" . $emprunt->titre . "</td>";
                            echo "<td>" . $emprunt->prenom . " " . $emprunt->nom . "</td>";
                            echo "<td>" . date('d/m/Y', strtotime($emprunt->dateemprunt)) . "</td>";
                            echo "</tr>";
                        }
                        
                        echo "</table>";
                        
                    } else {
                        // Aucun emprunt en cours
                        echo "<div class='alert alert-info'>Vous n'avez aucun emprunt en cours.</div>";
                    }
                    ?>
                    
                    <a href='recherchelivres.php' class='btn btn-primary mt-3'>Retour à la recherche</a>
                </div>
                
                <div class="col-sm-3">
                    <?php
                    include("inscription.php");
                    ?>
                </div>
            </div>
        </div>
    </body>
</html>