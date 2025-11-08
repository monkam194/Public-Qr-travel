<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nomAgence</title>
    <link rel="stylesheet" href="../css/info-voyagessss.css">
    <script src="https://kit.fontawesome.com/cb3ea4ee00.js" crossorigin="anonymous"></script>


</head>

<body>
   
    <header>
      
        <div class="logo">
            <img class="mylogo" src="../logo/1-removebg-preview.png" alt="">
        </div>
        
    </header>
    <div class="full-container">
        <!--left-sidebar-->
        <div class="recap">
            <div class="recap-heure">
                <h1>Récapitulatif voyage</h1>
                <div class="info-voyage">
                    <?php
                        require "../admin/database.php";
                        if (!empty($_GET['id'])) {
                            $id = checkInput($_GET['id']);
                        }
                        
                        $db = Database::connect();
                        $recupData = $db->prepare('SELECT * FROM trajets WHERE id=?');
                        $recupData->execute(array($id));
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
                                                <div class="ville-quartier_1"><h2>' . $trajets['quartier_depart_desc'] . '</h2><h3>' . $trajets['quartier_depart'] . '</h3></div><br><br>
                                                <div class="ville-quartier_2"><h2>' . $trajets['quartier_arrive_desc'] . '</h2><h3>' . $trajets['quartier_arrive'] . '</h3></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="prix">
                                    <h1>Prix 1 voyageur(s) </h1>
                                    <h2>' . $trajets['prix'] . ' Fcfa</h2>
                                </div>';
            
                                $info = $db->prepare('SELECT classe_categories.nom FROM classe_categories INNER JOIN trajets ON trajets.classe_category=classe_categories.id WHERE trajets.id=?');
                                $info->execute(array($id));
                            while($trajets = $info->fetch()){
                                echo '<div class="prix">
                                        <h1>statut </h1>
                                        <h3><i class="fa-solid fa-crown"></i>' . $trajets['nom'] . '</h3>
                                    </div>';
                            
                            }
            
                            $step_1 = $db->prepare('SELECT equipement FROM car_options INNER JOIN trajets ON trajets.vehicule=car_options.vehicule WHERE trajets.id = ?');
                            $step_1->execute(array($id));
                            echo '<div class="equipements">
                                    <div class="equipement">';
                                        while($car_option = $step_1->fetch()){
                                            $step_2 = $db->prepare('SELECT * FROM equipements WHERE id = ?');
                                            $step_2->execute(array($car_option['equipement']));
                                            while($equipement = $step_2->fetch()){
                                                echo '<h2>' . $equipement['nom'] . '</h2>';
                                            }
                                        }
                            echo '  </div>
                                </div>
                            </div>';
                        }
                    ?>
                    
                    

        <!---right-sidebar-->
        <div class="info-passager">
        <div class="recap">
            <div class="recap-heure">
                <h1>Récapitulatif voyage</h1>
                <div class="info-voyage">
                    <?php

                        if (!empty($_GET['nbre_passager'])) {
                            
                            if ($_GET['nbre_passager'] < 8  && $_GET['nbre_passager'] > 0) {
                                $nbre_passager = checkInput($_GET['nbre_passager']);
                            }else {
                                $nbre_passager = 01;
                            }
                        }
                        if (!empty($_GET['id'])) {
                            $id = checkInput($_GET['id']);
                        }
                        $i = 0;
                        $j = 0;
                        $temp = $nbre_passager;
                        $temp_1 = $nbre_passager;
                        $emailError = $numero_clientError = $email = $numero_client = "";
                        $nom = [];
                        $prenom = [];
                        $nomError = [];
                        $prenomError = [];
                        while ($temp > 0) {
                            $nom[$i] = '';
                            $prenom[$i] = '';
                            $nomError[$i] = '';
                            $prenomError[$i] = '';
                            $temp--;
                            $i++;
                        }

                        if(!empty($_POST)){
                            $isSuccess = true;
                            while ($temp_1 > 0) {
                                $nom[$j] = checkInput($_POST['nom_' . $j + 1 . '']);
                                $prenom[$j] = checkInput($_POST['prenom_' . $j + 1 . '']);
                                if (empty($nom[$j])) {
                                    $nomError[$j] = "Entrez votre nom SVP !";
                                    $isSuccess = false;
                                }
                                if (empty($prenom[$j])) {
                                    $prenomError[$j] = "Entrez votre prenom SVP !";
                                    $isSuccess = false;
                                }
                                
                                $temp_1--;
                                $j++;
                            }
                            //$nom = checkInput($_POST['nom']);
                            //$prenom = checkInput($_POST['prenom']);
                            $email = checkInput($_POST['email']);
                            $numero_client = checkInput($_POST['numero_client']);
                            

                            /*if (empty($nom)) {
                                $nomError = "Entrez votre nom SVP !";
                                $isSuccess = false;
                            }
                            if (empty($prenom)) {
                                $prenomError = "Entrez votre prenom SVP !";
                                $isSuccess = false;
                            }*/
                            if (empty($email)) {
                                $emailError = "veuillez entré une adresse mail pour l'envoie de votre ticket";
                                $isSuccess = false;
                            }else if(!isEmail($email)){
                                $emailError = "Désolé mais cet email n'est pas correct";
                                $isSuccess = false;
                            }
                            if(!isPhone($numero_client)){
                                $numero_clientError = "Un vrai numero de télephone svp";
                                $isSuccess = false;
                            }
                            if ($isSuccess) {
                                header('location: trajet-option.php?id='.$id.'&nom='.serialize($nom).'&prenom='.serialize($prenom).'&email='.$email.'&numero_client='.$numero_client.'&nbre_passager='.$nbre_passager);
                            }
                            
                            
                            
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
                        $recupData = $db->prepare('SELECT * FROM trajets WHERE id=?');
                        $recupData->execute(array($id));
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
                                                <div class="ville-quartier_1"><h2>' . $trajets['quartier_depart_desc'] . '</h2><h3>Pitouaré</h3></div><br><br>
                                                <div class="ville-quartier_2"><h2>' . $trajets['quartier_arrive_desc'] . '</h2><h3>Yassa</h3></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="prix">
                                    <h1>Prix 1 voyageur(s) </h1>
                                    <h2>' . $trajets['prix'] . ' Fcfa</h2>
                                </div>';
            
                                $info = $db->prepare('SELECT classe_categories.nom FROM classe_categories INNER JOIN trajets ON trajets.classe_category=classe_categories.id WHERE trajets.id=?');
                                $info->execute(array($id));
                            while($trajets = $info->fetch()){
                                echo '<div class="prix">
                                        <h1>statut </h1>
                                        <h3><i class="fa-solid fa-crown"></i>' . $trajets['nom'] . '</h3>
                                    </div>';
                            
                            }
            
                            $step_1 = $db->prepare('SELECT equipement FROM car_options INNER JOIN trajets ON trajets.vehicule=car_options.vehicule WHERE trajets.id = ?');
                            $step_1->execute(array($id));
                            echo '<div class="equipements">
                                    <div class="equipement">';
                                        while($car_option = $step_1->fetch()){
                                            $step_2 = $db->prepare('SELECT * FROM equipements WHERE id = ?');
                                            $step_2->execute(array($car_option['equipement']));
                                            while($equipement = $step_2->fetch()){
                                                echo '<h2>' . $equipement['nom'] . '</h2>';
                                            }
                                        }
                            echo '  </div>
                                </div>
                            </div>';
                        }
                    ?>
        

            <div class="title">
                <h1>Complétez vos informations</h1>
            </div>
            
            <section class="container forms">
                
                <form role="form" action="<?php echo 'info-passager.php?id=' . $id . '&nbre_passager=' . $nbre_passager ?>" method="post">
                    <div class="form login">

                        <div class="form-contain">
                            <?php
                                $a = 1;
                                while ($nbre_passager > 0) {
                                    echo '<h2 class="forgot-pass">Passager ' . $a . '</h2>
                                        <div class="field_1 input-field">
                                            <input type="text" name="nom_' . $a . '" placeholder="Nom" class="input" value="' . $nom[$a - 1] . '" >
                                            <p class="error">' . $nomError[$a - 1] . '</p>
                                        </div>
                    
                                        <div class="field input-field">
                                            <input type="text" name="prenom_' . $a . '" placeholder="Prenom" class="input" value="' . $prenom[$a - 1] . '">
                                            <p class="error">' . $prenomError[$a - 1] . '</p>
                                        </div>';
                                        $nbre_passager--;
                                        $a++;
                                }
                            
                            
                            ?>
                                
                            <div class="form-link">
                                <h2>votre ticket sera envoyé par cette adresse mail</h2>
                            </div>
        
                            <div class="field input-field">
                                <input type="email" name="email" placeholder="Email" class="input" value="<?php echo $email; ?>">
                                <p class="error"><?php echo $emailError ?></p>
                            </div>
        
                            <div class="form-link">
                                <h2>Les sms sont envoyé en cas de retard (facultatif)</h2>
                            </div>
        
                            <div class="field input-field">
                                <input type="tel" name="numero_client" placeholder="Numéro de télephone" class="input" value="<?php echo $numero_client; ?>">
                                <p class="error"><?php echo $numero_clientError ?></p>
                            </div>
            
                                
            
                            
                            <div class="form-link">
                                    <span>comment faire en cas <a href="#" class="signup-link">d'annulation</a>?</span>
                            </div>
                        </div> 
                
                        <div class="line"></div>
        
                        <div class="media-option">
                            <a href="#" class="field phone">
                                <i  class="phone-icon fa-duotone fa-phone"></i>
                                <span>Demander une assistance</span>
                            </a>
                        </div>
                    
                    </div>
                    <div class="field button-field">
                        <input type="submit" name="valider" value="Valider">
                    </div>
                </form>
            </section>
        </div>
    </div>
    
   

</body>

</html>