<?php
//on recup le nom de la page grace a la supervariable $_SERVER['REQUEST_URI'] puis on la nettoie

$TitrePage = trim($_SERVER['REQUEST_URI'], "/") ;

//je parcours le tableau menu a la recherhe de la coresspondande entre la page et les infos du tableau
foreach ($menu as $value) {
    if (trim($value['link'], "/") == $TitrePage){
        $DescriptionPage = $value['description']; // j'accede au valeurs une fois que je pointe sur les bonnes données de la page
        $KeywordsPage = $value['keywords']; //
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <title><?= $TitrePage ?></title>
    <meta name="description" content="<?= $DescriptionPage ?>" />
    <meta name="keywords" content="<?= $KeywordsPage ?>">

    <link rel="stylesheet" type="text/css" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?= URL_ROOT ?>/css/menufullpage.css" rel="stylesheet" type="text/css">

    <script type="text/javascript" language="javascript" src="http://code.jquery.com/jquery-1.12.3.js"></script>
    <script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript" language="javascript" src="<?= URL_ROOT ?>/js/jquery.cropit.js"></script>

    <link href='https://fonts.googleapis.com/css?family=Montserrat+Alternates:400,700' rel='stylesheet' type='text/css'>
</head>

<body>
    <a href="#menu" class="menu-link">
        <span>toggle menu</span>
    </a>
    <!-- Début menu à remplacer avec les tableaux de config.php -->
    <nav id="menu" class="panel" role="navigation">


        <ul>

            <?php
            // stock les valeur de menu dans un tableau a index int pour le travailler avec la boucle for
            $itemList = array_values($menu);

            echo "<li>"; 

            for ($i=1; $i < 10; $i++ ) { 

                echo '<div><a href="'.URL_ROOT.'/'.$itemList[$i-1]['link'].'">'.$itemList[$i-1]['titre'].'</a></div>';

                //gere si elle doit teerminer une ligne li
                if ($i % $NbreElementLigne == 0){
                    echo "</li>";
                    echo "<li>";
                }
            }

            echo "</li>"

            ?>

        </ul>



            <!-- <li>
                <div><a href="<?= URL_ROOT ?>/helpers/">Les helpers</a></div>
                <div><a href="<?= URL_ROOT ?>/classe/">La classe</a></div>
            </li>    
            <li>
                <div><a href="<?= URL_ROOT ?>/note/">La note</a></div>
                <div><a href="<?= URL_ROOT ?>/menu/">Le menu</a></div>
            </li>
            <li>
                <div><a href="<?= URL_ROOT ?>/referencement/">Référencement</a></div>
                <div><a href="<?= URL_ROOT ?>/vignettes/">Les vignettes</a></div>
            </li>
            <li>
                <div><a href="<?= URL_ROOT ?>/morpion/">Le morpion</a></div>
                <div><a href="<?= URL_ROOT ?>/news/">Les news</a></div>
            </li>
            <li>  
                <div><a href="<?= URL_ROOT ?>/fichier-csv/">Fichier CSV</a></div>
            </li> -->

        
    </nav>
    <!-- Fin menu à remplacer avec les tableaux de config.php -->