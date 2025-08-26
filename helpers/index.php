<?php include '../config.php'; ?>
<?php include '../header.php'; ?>

<div class="general-content">
    <h1>Les helpers</h1>
    <h2>Explications sur l'exercice</h2>
    <p>Faites une requête dans la base de données liées à ces exercices pour retourner la totalité des utilisateurs.
        Faites du PHP pour mélanger ce résultat et obtenir 4 utilisateurs au hasard.</p>
    <h2>Résultat</h2>

    <!-- Début du code à remplacer par votre PHP -->

    <?php
    
    $getUsers = $dbconnexion->query('select nom, prenom FROM users');
    $listUsers = $getUsers->fetchAll(PDO::FETCH_ASSOC);  

    shuffle($listUsers);

    // foreach ($listUsers as $users) {
    // print_r($users);
    // echo "<br>";
    // }

    ?>

<?php for ($i = 0; $i < 4; $i++): ?>

    <?php echo "<div class='choix-aleatoire'>{$listUsers[$i]['prenom']} {$listUsers[$i]['nom']}</div>"; ?>

<?php endfor ?>

    <!-- Fin du code à remplacer par votre PHP -->

    <script>
        $(document).ready(function () {
            $('.menu-link').menuFullpage();
        });
    </script>
</div>

<?php include '../footer.php'; ?>