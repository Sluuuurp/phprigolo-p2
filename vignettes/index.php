<?php include '../config.php'; ?>
<?php include '../header.php'; ?>


<!-- début traitement image upload-->
<?php

  if (!empty($_SESSION['form_done']) && $_SESSION['form_done'] === true) {
    echo "image traiter";
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['image-data'])) {
    // Traiter le formulaire
    $basename = pathinfo($_POST['NomVignette'], PATHINFO_FILENAME);
    $newFilename = $basename . ".jpg";

    $imgPng = imagecreatefrompng($_POST['image-data']);
    imagejpeg($imgPng, __DIR__ . "/vignettes/" . $newFilename);

    $_SESSION['form_done'] = true;

    // Redirection
    header('Location: index.php');
    exit;
  }


  if (isset($_SESSION['form_done'])) {
    unset($_SESSION['form_done']);
  }

?>
<!-- fin traitement image upload-->



<div class="general-content">
  <h1>Les vignettes</h1>
  <h2>Explications sur l'exercice</h2>
  <p>Vous devez faire le script pour que les vignettes soient enregistrées dans le répertoires "vignettes", les
    vignettes dans ce répertoire doivent être visibles sur cette page. La vignette doit avoir le même nom que le fichier
    original. Pour info, le format pour l'image envoyée par le formulaire est un .png, il vous faudra donc convertir
    d'une manière ou d'une autre l'image téléchargée pour que l'image finale soit au format .jpg
  </p>
  <h2>Faire une vignette</h2>
  <div>
    <div class="image-uploader">
      <form action="<?= URL_ROOT ?>/vignettes/" method="post">
        <div class="image-editor">
          <input type="file" class="cropit-image-input btn btn-default btn-lg" name="NomVignette">
          <div class="cropit-preview"></div>
          <div class="image-size-label">
            Redimensionner l'image
          </div>
          <input type="range" class="cropit-image-zoom-input">
          <input type="hidden" name="image-data" class="hidden-image-data" />
          <button type="submit" class="btn btn-default btn-lg">Enregistrer la vignette</button>
        </div>
      </form>
    </div>
  </div>
  <h2>Vignettes disponibles</h2>
  <!-- début gallerie image -->

  <?php

  $imgList = scandir('vignettes') ;

  for ($i = 2; $i < count($imgList); $i++){
      echo '<img src="'.URL_ROOT.'/vignettes/vignettes/'.$imgList[$i].'" class="vignettes">';
  }

  ?>

  <!-- <img src="<?= URL_ROOT ?>/vignettes/vignettes/ballerine-acajou-gris.jpg" class="vignettes">
  <img src="<?= URL_ROOT ?>/vignettes/vignettes/ballerine-ella-rose.jpg" class="vignettes">
  <img src="<?= URL_ROOT ?>/vignettes/vignettes/ballerine-ella-taupe.jpg" class="vignettes">
  <img src="<?= URL_ROOT ?>/vignettes/vignettes/lpb-escarpin-beige.jpg" class="vignettes">
  <img src="<?= URL_ROOT ?>/vignettes/vignettes/lpb-escarpin-noir.jpg" class="vignettes">
  <img src="<?= URL_ROOT ?>/vignettes/vignettes/reine.jpg" class="vignettes">
  <img src="<?= URL_ROOT ?>/vignettes/vignettes/saumon.jpg" class="vignettes">
  <img src="<?= URL_ROOT ?>/vignettes/vignettes/savoyarde.jpg" class="vignettes"> -->

  <!-- Fin gallerie image -->
  <script>
    $(document).ready(function () {
      $('.menu-link').menuFullpage();
    });
  </script>
  <script>
    $(function () {
      $('.image-editor').cropit();

      $('form').submit(function () {
        var imageData = $('.image-editor').cropit('export');
        $('.hidden-image-data').val(imageData);

        return true;
      });
    });
  </script>
  <?php include '../footer.php'; ?>