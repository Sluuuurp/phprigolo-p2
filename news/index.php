<?php include '../config.php'; ?>
<?php include '../header.php'; ?>
<div class="general-content">
    <h1>Les news du monde</h1>
    <h2>Explications sur l'exercice</h2>
    <p>A partir de l'url suivante <a href="https://www.lemonde.fr/sitemap_news.xml"
            target="_blank">https://www.lemonde.fr/sitemap_news.xml</a>, allez chercher toutes les dernières news du
        monde, présenter le titre, la date et évidemment un lien sur le titre pour lire l'article !
    </p>
    <h2>Résultat</h2>

    <?php 

    function tabArticle(){
        //recup fichier xml
        $url = "https://www.lemonde.fr/sitemap_news.xml";
        $xml = simplexml_load_file($url);

        if (!$xml){
            echo "fichier XML non charger";
        }else{
            echo "succés !!!";
        }

        $namespaces = $xml->getNamespaces(true); //permet de pointer sur le namespaces
    
        //conversion en objet du xml
        foreach ($xml->url as $newsInfo) {
            $inf= $newsInfo->children($namespaces['news']); // pointe sur le namespaces "news"
            $titre = $inf->news->title; //le titre de l'article
            $lien = $newsInfo->loc; // le lien de larticle
            $date = $newsInfo->lastmod;

            echo'
            <tr>
                <td><a href="'.$lien.'"
                        target="_blank">'.$titre.'</a></td>
                <td>'.$date.'</td>
            </tr>
            ';
        }
    }

    // le code ci dessus peut etre plus simple graces a la fonction registerXPathNamespace()


    ?>

    
    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Date</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Titre</th>
                <th>Date</th>
            </tr>
        </tfoot>
        <tbody>

           <?php tabArticle() ?>
            
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function () {
        $('.menu-link').menuFullpage();
        $('#example').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.12/i18n/French.json"
            }
        });
    });
</script>
<?php include '../footer.php'; ?>