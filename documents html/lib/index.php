<?php
    require '../../admin/database.php';
    $db = Database::connect();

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
        $emailTo = $email;
    }
    if(!isEmail($email)){
        header('location: ../info-passager.php?id='.$id.'&nbre_passager='.$nbre_passager);
    }
    if (!empty($_GET['numero_client'])) {
        $numero_client = checkInput($_GET['numero_client']);
    }else {
        $numero_client = "";
    }
    if(!isPhone($numero_client)){
        header('location: ../info-passager.php?id='.$id.'&nbre_passager='.$nbre_passager);
    }
    if (!empty($_GET['nbre_passager'])) {
        $nbre_passager = checkInput($_GET['nbre_passager']);
    }
    

    $PriceData = $db->prepare('SELECT * FROM trajets WHERE id=?');
    $PriceData->execute(array($id));
    $newPrice = $PriceData->fetch();
    
    
    for ($i=0; $i < $nbre_passager; $i++) { 
        $newPrice['prix'] = $newPrice['prix'] + $price[$i];
    }

    $recup = $db->prepare('SELECT * FROM reservation_infos WHERE email=? AND prix=?');
    $recup->execute(array($email,$newPrice['prix']));
    $reservation_info = $recup->fetch();
    if (empty($reservation_info)) {
        $reservationData = $db->prepare("INSERT INTO reservation_infos (email,prix) values(?,?) ");
        $reservationData->execute(array($email,$newPrice['prix']));
        $recup_2 = $db->prepare('SELECT * FROM reservation_infos WHERE email=? AND prix=?');
        $recup_2->execute(array($email,$newPrice['prix']));
        $reservation_info = $recup_2->fetch();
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
    <link rel="stylesheet" href="css/MyQRR.css">
    <script src="https://kit.fontawesome.com/cb3ea4ee00.js" crossorigin="anonymous"></script>


</head>

<body>
   
    <header>
      
        <div class="logo">
            <img class="mylogo" src="../../logo/1-removebg-preview.png" alt="">
        </div>
        
    </header>
    <div class="full-container">
        <?php

            echo "<div class='care'>paiement effectué! Votre QR-code a";
            

            include('phpqrcode/qrlib.php');
            
            // how to save PNG codes to server
            
            $tempDir = "qrcodes/";
            
            $codeContents = 'http://localhost/projet%20QR-Travel/documents%20html/ticket.php?id='. $id .'&nom='. serialize($nom) .'&prenom='. serialize($prenom) .'&email='. $email .'&numero_client='. $numero_client .'&nbre_passager='. $nbre_passager .'&numSiege='. serialize($numSiege) .'&newPrice='. $newPrice['prix'];
            
            // we need to generate filename somehow, 
            // with md5 or with database ID used to obtains $codeContents...
            $fileName = '005_file_'.md5($codeContents).'.png';
            
            $pngAbsoluteFilePath = $tempDir.$fileName;
            $urlRelativeFilePath = $tempDir.$fileName;
            
            // generating
            if (!file_exists($pngAbsoluteFilePath)) {
                QRcode::png($codeContents, $pngAbsoluteFilePath);
                $headers = "From: monkamjose41@gmail.com\r\nReply-To: no-reply@gmail.com\n";
                $delim = md5(uniqid(rand()));

                $headers .= "MIME-Version: 1.0 \n"; //il sagit de l'extension multi fonction d'un courier internet
                $headers .= "Content-Type: multipart/mixed;boundary=\"$delim\" \n"; //permet de spécifier qu'on va envoyer dans le mail différent type de donnée(image,text,document)
                $headers .= "\n";

                $emailText = "--$delim \n";
                $emailText .= "Content-Type: text/plain; charset=\"utf-8\" \n";
                $emailText .= "Content-Transfer-Encoding: 8bit \n";
                $emailText .= "\n";

                $emailText .= "Vous etes enfin pret à voyager. Votre ticket qr-code est lié à ce mail, télécharger le !";
                $emailText .= "\n";

                $fichier = $urlRelativeFilePath;
                $jointe = file_get_contents($fichier);
                $jointe = chunk_split(base64_encode($jointe));

                $emailText .= "--$delim \n";
                $emailText .= "Content-Type: image/png;name\"ticket\" \n";
                $emailText .= "Content-Transfer-Encoding:base64 \n";
                $emailText .= "Content-Disposition: inline; filename=\"ticket\" \n";
                $emailText .= "\n";
                $emailText .= $jointe."\n";
                $emailText .= "\n";

                $emailText .= "--$delim--";

                echo " été envoyé dans votre adresse mail et est disponible sur l'onglet mes tickets</div>" ;
                mail($emailTo, "Votre commande a bien été traiter", $emailText, $headers);
                if (isset($_COOKIE["type_client"])) {
                    $statement = $db->prepare("INSERT INTO tickets (image,client,trajet) values(?,?,?) ");
                    $statement->execute(array($fileName,$_COOKIE["id_client"], $id));
                    
                }
                for ($i=0; $i < $nbre_passager; $i++) { 
                    $recupData = $db->prepare('SELECT * FROM passagers WHERE nom=? AND prenom=? AND client=? AND trajet=?');
                    $recupData->execute(array($nom[$i], $prenom[$i], $_COOKIE["id_client"], $id));
                    $passager = $recupData->fetch();
                    
                    if (empty($passager)) {
                        $statement = $db->prepare("INSERT INTO passagers (nom,prenom,client,trajet) values(?,?,?,?) ");
                        $statement->execute(array($nom[$i],$prenom[$i],$_COOKIE["id_client"],$id));
                        $newData = $db->prepare('SELECT * FROM passagers WHERE nom=? AND prenom=? AND client=? AND trajet=?');
                        $newData->execute(array($nom[$i], $prenom[$i], $_COOKIE["id_client"], $id));
                        $Newpassager = $newData->fetch();
                        if ($numSiege[$i] != "R") {
                            $insertData = $db->prepare("INSERT INTO sieges (numero_siege,prix_siege,passager) values(?,?,?) ");
                            $insertData->execute(array($numSiege[$i],$price[$i],$Newpassager['id']));
                        
                        }
                        $reservation = $db->prepare("INSERT INTO reservations (client,trajet,passager,reservation_info) values(?,?,?,?) ");
                        $reservation->execute(array($_COOKIE["id_client"],$id,$passager['id'],$reservation_info['id']));
                    }else {
                        if ($numSiege[$i] != "R") {
                            $insertData = $db->prepare("INSERT INTO sieges (numero_siege,prix_siege,passager) values(?,?,?) ");
                            $insertData->execute(array($numSiege[$i],$price[$i],$passager['id']));
                        
                        }
                        $reservation = $db->prepare("INSERT INTO reservations (client,trajet,passager,reservation_info) values(?,?,?,?) ");
                        $reservation->execute(array($_COOKIE["id_client"],$id,$passager['id'],$reservation_info['id']));
                    }
                }
                
                
            } else {
                echo " Déjà été envoyé dans votre adresse mail et est disponible sur l'onglet mes tickets</div>";
                
            }
            
            echo "<div class='instruction'> <h1>Présentez ce QR-code au controleur à l'entré de votre bus</h1> </div>";
            echo '<div class="passagers">
                        <img src="image/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg" />
                        <h2>' . $_COOKIE["nom"] . '</h2>
                
                    </div>';
            
            // displaying
            echo '<div class="QR-code"><img src="'.$urlRelativeFilePath.'" /></div>';
            echo '  <div class="download">
                        <a href="'.$urlRelativeFilePath.'" download="ticket23'.$id.'" ><input  type="submit"  value="Télécharger le QR-ticket" class="valider"></a>
                    </div>'
        ?>
        
    </div>
    
   
            
</body>

</html>

