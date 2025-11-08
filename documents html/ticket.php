<?php
  require '../admin/database.php';

  if (!empty($_GET['id'])) {
    $id = checkInput($_GET['id']);
  }
  if (!empty($_GET['nom'])) {
    $serialized_nom = $_GET['nom'];
    $nom = unserialize($serialized_nom);
  }
  if (!empty($_GET['prenom'])) {
    $serialized_prenom = $_GET['prenom'];
    $prenom = unserialize($serialized_prenom);
  } 
  if (!empty($_GET['numSiege'])) {
    $serialized_numSiege = $_GET['numSiege'];
    $numSiege = unserialize($serialized_numSiege);
  } 
  if (!empty($_GET['price'])) {
    $serialized_price = $_GET['price'];
    $price = unserialize($serialized_price);
  } 
  if (!empty($_GET['email'])) {
    $email = checkInput($_GET['email']);
  }
  if (!empty($_GET['numero_client'])) {
    $numero_client = checkInput($_GET['numero_client']);
  }else {
    $numero_client = "";
  }
  if (!empty($_GET['nbre_passager'])) {
    $nbre_passager = checkInput($_GET['nbre_passager']);
  }
  if (!empty($_GET['newPrice'])) {
    $newPrice = checkInput($_GET['newPrice']);
  }
   

 
        
        
        

  function isPhone($var){
      return preg_match("/^[0-9 ]*$/", $var);
  }
  function isEmail($var){
      return filter_var($var, FILTER_VALIDATE_EMAIL);
  }
  function checkInput($data){
      $data = trim($data);
      $data = stripslashes($data);
      $data = htmlspecialchars($data);
      return $data;
  }

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>QR-travel</title>
    <link rel="stylesheet" href="../css/tickets.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  </head>
  <body>
    <header>
      
      <div class="logo">
        <img class="mylogo" src="../logo/1-removebg-preview.png" alt="">
      </div>
      
    </header>
    <div class="recap">
      <div class="recap-heure">
          <h1>Ticket de bus (valide)</h1>
          <div class="info-voyage">
        <?php
                                
          // if (!empty($_GET['id'])) {
          //     $id = checkInput($_GET['id']);
          // }
          
          $db = Database::connect();
          $recupData = $db->prepare('SELECT * FROM trajets WHERE id=?');
          $recupData->execute(array($id));
          $isSiege = false;
          for ($i=0; $i < $nbre_passager; $i++) { 
            if ($numSiege[$i] != "R") {
              $isSiege = true;
              break;
            }
          }
          while($trajets = $recupData->fetch()){
            echo '  <div class="date">
                      <h2>Date:</h2>
                      <h2 class="date-column">' . $trajets['date'] . '</h2>
                    </div>
                    <div class="user-trajet">
                      <div class="timelaps">
                        <h2>' . substr( str_repeat(0, 2).$trajets['heure_depart'], -2) . ':' . substr(str_repeat(0, 2).$trajets['minute_depart'], -2) . '</h2><br><br><br>
                        <h2>' . substr(str_repeat(0, 2).$trajets['heure_arrive'], -2) . ':' . substr(str_repeat(0, 2).$trajets['minute_arrive'], -2) . '</h2>   
                      </div>
                      <img src="../logo/down.png" alt="">  
                      <div class="trajet-ville">
                        <div class="ville-quartier_1"><h3>' . $trajets['quartier_depart'] . '</h3></div><br><br>
                        <div class="ville-quartier_2"><h3>' . $trajets['quartier_arrive'] . '</h3></div>
                      </div>
                    </div>
                </div>
            </div>

            <div class="prix">
              <h1>Prix total </h1>
              <h2>' . $newPrice . ' Fcfa</h2>
            </div>';

            $realSiege = [];
            $count = 0;
            for ($i=0; $i < $nbre_passager; $i++) {
              if ($numSiege[$i] == "R") {
                
              }else {
                $realSiege[$count] = $numSiege[$i];
                $count++;
              }
              
            }
            $info = $db->prepare('SELECT classe_categories.nom FROM classe_categories INNER JOIN trajets ON trajets.classe_category=classe_categories.id WHERE trajets.id=?');
            $info->execute(array($id));
            while($trajets = $info->fetch()){
                echo '<div class="prix">
                      <h1>statut </h1>
                      <h3><i class="fa-solid fa-crown"></i>' . $trajets['nom'] . '</h3>
                    </div>
                    <div class="equipements">
                      <div class="equipement">';
                      if ($isSiege == false) {
                        echo '<h2>Siège: Non</h2>
                            </div>
          
                          </div>';
                      }else if($isSiege = true) {
                        echo '<h2>Siège: oui(';
                        for ($i=0; $i < $count; $i++) {

                          if ($i == ($count -1)) {
                            echo $realSiege[$i];
                          }else {
                            echo $realSiege[$i] .',';
                          }
                          
                          
                        } echo ')</h2>
                            </div>
          
                          </div>';
                      }

            }
            
          }
        ?>

      
        
    </div>
    <div class="box-comments">
            <div class="title-box-2">
              <h4 class="title-comments title-left"><?php echo $nbre_passager; ?> passager(s)</h4>
            </div>
            <ul class="list-comments">


              <?php
                for ($i=0; $i < $nbre_passager; $i++) { 
                  echo '<li>
                        <div class="comment-avatar">
                        <img src="../logo/user.png" alt="">
                        </div>
                        <div class="comment-details">
                        <h4 class="comment-author">'. $nom[$i] .' '. $prenom[$i] .'</h4>';
                        if ($numSiege[$i] != "R") {
                          echo '<span>Siège '. $numSiege[$i] .'</span>';
                        }
                        echo '</div>
                          </li>';
                }
                
              
              ?>
            <!--  <li>
                <div class="comment-avatar">
                <img src="../logo/user.png" alt="">
                </div>
                <div class="comment-details">
                  <h4 class="comment-author">MONKAM JOSE</h4>
                  <span>Siège 1A</span>
                  <!--<p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolores reprehenderit, provident cumque
                    ipsam temporibus maiores
                    quae natus libero optio, at qui beatae ducimus placeat debitis voluptates amet corporis.
                  </p>
                  <a href="3">Reply</a>
                </div>
              </li>
              






              <li>
                <div class="comment-avatar">
                  <img src="../logo/user.png" alt="">
                </div>
                <div class="comment-details">
                  <h4 class="comment-author">Carmen Vegas</h4>
                  <span>Siège 2A</span>
                  
                </div>
              </li>
              
              <li>
                <div class="comment-avatar">
                  <img src="../logo/user.png" alt="">
                </div>
                <div class="comment-details">
                  <h4 class="comment-author">Oliver Colmenares</h4>
                  <span>Siège 3A</span>
                  
                </div>
              </li>-->
            </ul>
          </div>
    
    

    

  </body>
</html>
