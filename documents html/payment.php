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
    
   

    if(!empty($_POST)){
        $isSuccess = true;

        for ($i=0; $i < $nbre_passager ; $i++) { 
            if (!empty($_GET['nom_'.$i+1])) {
                $nom[$i] = checkInput($_GET['nom_'.$i+1]);
            }
        }
        for ($i=0; $i < $nbre_passager ; $i++) { 
            if (!empty($_GET['prenom_'.$i+1])) {
                $prenom[$i] = checkInput($_GET['prenom_'.$i+1]);
            }
        }
        for ($i=0; $i < $nbre_passager ; $i++) { 
            if (!empty($_GET['price_'.$i+1])) {
                $price[$i] = checkInput($_GET['price_'.$i+1]);
            }
            if (empty($price[$i])) {
                $price[$i] = 0;
            }
        }
        for ($i=0; $i < $nbre_passager ; $i++) { 
            if (!empty($_GET['numSiege_'.$i+1])) {
                $numSiege[$i] = checkInput($_GET['numSiege_'.$i+1]);
            }
        }

        if (empty($email)) {
            $isSuccess = false;
        }else if(!isEmail($email)){
            $isSuccess = false;
        }
        if(!isPhone($numero_client)){
            $isSuccess = false;
        }

        if ($isSuccess) {
            header('location: lib/index.php?id='.$id.'&nom='.serialize($nom).'&prenom='.serialize($prenom).'&email='.$email.'&numero_client='.$numero_client.'&nbre_passager='.$nbre_passager.'&numSiege='.serialize($numSiege).'&price='.serialize($price));
        }else {
            header('location: info-passager.php?id='.$id.'&nbre_passager='.$nbre_passager);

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

?>

















<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nomAgence</title>
    <link rel="stylesheet" href="../css/paymentxxxxxx.css">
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
                        
                        // if (!empty($_GET['id'])) {
                        //     $id = checkInput($_GET['id']);
                        // }
                        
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
        <div class="right-recap">

            <form action="<?php echo 'payment.php?id=' . $id .'&email=' . $email . '&numero_client=' . $numero_client . '&nbre_passager=' . $nbre_passager;
                for ($i=0; $i < $nbre_passager ; $i++) { 
                    echo '&price_'.$i+1; echo '=' . $price[$i];
                }
                for ($i=0; $i < $nbre_passager ; $i++) { 
                    echo '&numSiege_'.$i+1; echo '=' . $numSiege[$i];
                }
                for ($i=0; $i < $nbre_passager ; $i++) { 
                    echo '&nom_'.$i+1; echo '=' . $nom[$i];
                }
                for ($i=0; $i < $nbre_passager ; $i++) { 
                    echo '&prenom_'.$i+1; echo '=' . $prenom[$i];
                } ?>" method="post">



                <div class="recap">
                    <div class="recap-heure">
                        <h1>Paiement</h1>
                        
                    </div>
                    <div class="container-onglets">
                        <input type="radio" value="mtn" name="slide" class="mtn" checked>
                        <input type="radio" value="orange" name="slide" class="orange">
                        <input type="radio" value="carte" name="slide" class="carte">
                        <label for="mtn" class="onglets active" data-anim="1">MTN MoMo</label>
                        <label for="orange" class="onglets" data-anim="2">Orange Money</label>
                        <label for="carte" class="onglets" data-anim="3">carte de credit</label>
                    </div>
                    
                    
                    <div class="contenu activeContenu" data-anim="1">
                        
                        <div class="field input-field">
                            <label for="">Numéro de télephone</label>
                            <input type="tel" placeholder="683078477" class="input" >
                        </div>

                        
                    </div>

                    <div class="contenu" data-anim="2">
                        
                        <div class="field input-field">
                            <label for="">Numéro de télephone</label>
                            <input type="tel" placeholder="695277677" class="input" >
                        </div>

                        
                    </div>

                    <div class="contenu" data-anim="3">
                        
                        <div class="field input-field">
                            <label for="">Numéro de carte</label>
                            <input type="tel" placeholder="1111 2222 3333 4444" class="input" >
                            <div class="carte-info">
                                <div class="carte-field">
                                    <label for="">date d'expiration</label>
                                    <input type="tel" placeholder="MM/YY" class="input" >
                                </div>
                                <div class="carte-field">
                                    <label for="">CVC / CVV</label>
                                    <input type="tel" placeholder="123" class="input" >
                                </div>
                                

                            </div>
                        </div>

                        
                    </div>
                
                
            
                
                
                </div>
                <div class="validation">
                    
                    <div class="button">
                        <div class="back">
                            <h2>Retour</h2>
                        </div>
                        
                        <input  type="submit"  value="Payer" class="validated">
                        
                        
                        
                    </div>
                    
                    
                </div>
            </form> 
        </div>
        
    </div>
    
   
    <script src="../js/payment.js"></script>
</body>

</html>