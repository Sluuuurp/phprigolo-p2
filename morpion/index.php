<?php include '../config.php'; ?>
<?php include '../header.php'; ?>


<div class="general-content">
  <h1>Le morpion</h1>
  <h2>Explications sur l'exercice</h2>
  <p>Faire un jeu de morpion, l'adversaire et l'ordinateur, il n'y a pas deux joueurs.
  </p>
  <h2>Faire une partie</h2>


  <!-- Début php -->

  <?php


  $croix = URL_ROOT.'/img/croix.png';
  $rond  = URL_ROOT.'/img/rond.png';
  $vide  = URL_ROOT.'/img/vide.png';

  //**********************function ia *************************/
  function iaJoue($grille, $rond, $vide) {
      $vides = [];
      foreach ($grille as $i => $v) {
          if ($v === $vide) $vides[] = $i;
      }
      if ($vides) {
          $choix = $vides[array_rand($vides)];
          $grille[$choix] = $rond;
      }
      return $grille;
  }

  //************************function check win**************************** */

  function checkVictory($grille, $symbole) {
      $winningCombos = [
          [0,1,2], [3,4,5], [6,7,8], // ligne
          [0,3,6], [1,4,7], [2,5,8], // colonne
          [0,4,8], [2,4,6]           // diagonale
      ];

      foreach ($winningCombos as $combo) {
          if ($grille[$combo[0]] === $symbole &&
              $grille[$combo[1]] === $symbole &&
              $grille[$combo[2]] === $symbole) {
              return true;
          }
      }
      return false;
  }


  //reset la session pour rejouers
  if (isset($_GET['rejouer']) && $_GET['rejouer'] === 'ok') {
      unset($_SESSION['grille']);
      unset($_SESSION['winner']);
      header('Location: index.php');
      exit;
  }

  //créé mon tableau et le rempli avec la var $vide
  if (!isset($_SESSION['grille'])) {
      $_SESSION['grille'] = array_fill(0, 9, $vide);
  }

  //le coup du joueur
  if (!empty($_POST['case']) && empty($_SESSION['winner'])) {
      $case = (int)$_POST['case'] - 1; 
      $grille = $_SESSION['grille'];

      if ($grille[$case] === $vide) {
          $grille[$case] = $croix;

          // Vérifier si le joueur gagne
          if (checkVictory($grille, $croix)) {
              $_SESSION['grille'] = $grille;
              $_SESSION['winner'] = 'joueur';
              header('Location: index.php');
              exit;
          }

          // le coup de l'ia
          $grille = iaJoue($grille, $rond, $vide);

          // Vérifier si l’IA gagne
          if (checkVictory($grille, $rond)) {
              $_SESSION['grille'] = $grille;
              $_SESSION['winner'] = 'ia';
              header('Location: index.php');
              exit;
          }

          //verifie l'egalité
          if (!in_array($vide, $grille) && empty($_SESSION['winner'])) {
              $_SESSION['winner'] = 'nul';
          }

          $_SESSION['grille'] = $grille;
      }

      header('Location: index.php');
      exit;
  }

  $grille = $_SESSION['grille'];

?>


  <?php 
//affichage gagnant

  if (isset($_SESSION['winner'])){
    if($_SESSION['winner'] === 'joueur'){
      echo '<div style="text-align:center;margin-bottom:30px;width:100%;"><a href="'.URL_ROOT.'/morpion/?rejouer=ok"
      class="btn btn-info" style="font-size:50px;padding-left:100px;padding-right:100px;">Bravo, tu as gagné
      !!<br>Rejouer une partie</a></div>';

    }elseif ($_SESSION['winner'] === 'ia') {
      echo '<div style="text-align:center;margin-bottom:30px;width:100%;"><a href="'.URL_ROOT.'/morpion/?rejouer=ok"
      class="btn btn-info" style="font-size:50px;padding-left:100px;padding-right:100px;">Dommage, tu as perdue
      !!<br>Rejouer une partie</a></div>';
    }elseif($_SESSION['winner'] === 'nul'){
      echo '<div style="text-align:center;margin-bottom:30px;width:100%;"><a href="'.URL_ROOT.'/morpion/?rejouer=ok"
      class="btn btn-info" style="font-size:50px;padding-left:100px;padding-right:100px;">Egalité, personne n a gagné
      !!<br>Rejouer une partie</a></div>';
    }



  
  }

  ?>
  
  <form action="" method="Post">
      
  <table id="center">
    <tbody>
      <tr>
        <td class="carre" id="Zonea1"><button type="submit" name="case" value="1"><img src="<?= $_SESSION['grille'][0] ?>"></button></td>
        <td class="carre" id="Zonea2"><button type="submit" name="case" value="2"><img src="<?= $_SESSION['grille'][1] ?>"></button></td>
        <td class="carre" id="Zonea3"><button type="submit" name="case" value="3"><img src="<?= $_SESSION['grille'][2] ?>"></button></td>
      </tr>
      <tr>
        <td class="carre" id="Zoneb1"><button type="submit" name="case" value="4"><img src="<?= $_SESSION['grille'][3] ?>"></button></td>
        <td class="carre" id="Zoneb2"><button type="submit" name="case" value="5"><img src="<?= $_SESSION['grille'][4] ?>"></button></td>
        <td class="carre" id="Zoneb3"><button type="submit" name="case" value="6"><img src="<?= $_SESSION['grille'][5] ?>"></button></td>
      </tr>
      <tr>
        <td class="carre" id="Zonec1"><button type="submit" name="case" value="7"><img src="<?= $_SESSION['grille'][6] ?>"></button></td>
        <td class="carre" id="Zonec2"><button type="submit" name="case" value="8"><img src="<?= $_SESSION['grille'][7] ?>"></button></td> 
        <td class="carre" id="Zonec3"><button type="submit" name="case" value="9"><img src="<?= $_SESSION['grille'][8] ?>"></button></td>
      </tr>
    </tbody>
  </table>

  </form>
</div>

<!-- Fin php -->
<script>
  $(document).ready(function () {
    $('.menu-link').menuFullpage();
  });
</script>
<?php include '../footer.php'; ?>