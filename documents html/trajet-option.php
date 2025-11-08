<?php
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);

    function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

  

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
    if(!empty($_POST)){
        $isSuccess = true;
        
        for ($i=0; $i < $nbre_passager ; $i++) { 
            $numSiege[$i] = checkInput($_POST['numSiege-' . $i + 1 . '']);
            $price[$i] = checkInput($_POST['price-' . $i + 1 . '']);
            if (empty($numSiege[$i])) {
                $numSiege[$i] = "R";
            }
            if (empty($price[$i])) {
                $price[$i] = 0;
            }
        }

        /*if (empty($nom)) {
            $nomError = "Entrez votre nom SVP !";
            $isSuccess = false;
        }
        if (empty($prenom)) {
            $prenomError = "Entrez votre prenom SVP !";
            $isSuccess = false;
        }*/
        if (empty($email)) {
            $isSuccess = false;
        }else if(!isEmail($email)){
            $isSuccess = false;
        }
        if(!isPhone($numero_client)){
            $isSuccess = false;
        }
        if ($isSuccess) {
            header('location: formulaire_2.php?id='.$id.'&nom='.serialize($nom).'&prenom='.serialize($prenom).'&email='.$email.'&numero_client='.$numero_client.'&nbre_passager='.$nbre_passager.'&numSiege='.serialize($numSiege).'&price='.serialize($price));
            //header('location: ticket.php?id='.$id.'&nom='.serialize($nom).'&prenom='.serialize($prenom).'&email='.$email.'&numero_client='.$numero_client.'&nbre_passager='.$nbre_passager.'&numSiege='.serialize($numSiege).'&newPrice=10000');
        }else {
            header('location: info-passager.php?id='.$id.'&nbre_passager='.$nbre_passager);

        }
        
        
        
    }

    $db = Database::connect();
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $statement = $db->prepare('SELECT trajets.depart, trajets.destination FROM trajets WHERE id=?');
    $statement->execute(array($id));
    $ville = $statement->fetch();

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
    $recupData = $db->prepare('SELECT * FROM sieges WHERE trajet=?');
    $recupData->execute(array($id));
    $sieges = $recupData->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nomAgence</title>
    <link rel="stylesheet" href="../css/aaaaaaaaaa.css">
    
    <script src="https://kit.fontawesome.com/cb3ea4ee00.js" crossorigin="anonymous"></script>

</head>

<body>
    
   
    <header>
      
        <div class="logo">
            <img class="mylogo" src="../logo/1-removebg-preview.png" alt="">
        </div>
        
    </header>
    <form action="<?php echo 'trajet-option.php?id=' . $id .'&email=' . $email . '&numero_client=' . $numero_client . '&nbre_passager=' . $nbre_passager;
        for ($i=0; $i < $nbre_passager ; $i++) { 
            echo '&nom_'.$i+1; echo '=' . $nom[$i];
        }
        for ($i=0; $i < $nbre_passager ; $i++) { 
            echo '&prenom_'.$i+1; echo '=' . $prenom[$i];
        } ?>" method="post">    
        <div class="validation">
            <div></div>
            <div class="button">
                <div class="back">
                    <h2>Retour</h2>
                </div>
                <input  type="submit"  value="Continuer sans choix" class="validated">
            </div>
            <div></div>
            
        </div>
        <div class="full-container">

            <div></div>
            
            <div class="recap">
                <div class="recap-heure">
                    <h1>Austin, faites vous plaisir !</h1>
                    <div class="info-voyage">
                        <div class="date">
                        <h2>Voyagez sans stress en Profitant de l'option choix des sièges à moindre cout.</h2>
                        </div>
                        

                    </div>
                </div>
                
            </div>

            <div></div>

        </div>
        <div class="full-container-option">

            <div></div>
            <div class="container-option">
            
                <div class="recap">
                    
                    <div class="recap-heure">
                        <h1><img src="../logo/seat.png" alt=""> sélectionnez votre siège (facultatif)</h1>
                        <div class="info-voyage">
                            <div class="date">
                                <h2>Profitez du plus grand confort des places avant, de l'intimité des places arrière ou des sortis faciles sur les places en bordure.</h2><br>
                                <div class="seat-select">
                                    <div class="seat-select-left">
                                        <div class="seat-price">
                                            <div class="super-price">
                                                <div class="black"></div>
                                                <h2>500 Fcfa / siège</h2>
                                            </div>
                                            <div class="normal-price">
                                                <div class="blue"></div>
                                                <h2>300 Fcfa / siège</h2>
                                            </div>
                                        </div>
                                        <div class="bus-maquette">
                                            <div class="bus-maquette-left">
                                                <div class="wheel">
                                                    <img src="../logo/steering-wheel.png" alt="">
                                                </div>
                                                <div class="sieges">
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "1A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="best-seat" data-anim="1" src="../logo/car-seat.png" alt="">';
                                                                }
                                                            ?>
                                                            <!--<img class="no-seat" src="../logo/car-seat (1).png" alt="">
                                                            <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                            <img class="best-seat" data-anim="1" src="../logo/car-seat.png" alt="">-->
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "2A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="best-seat" data-anim="2" src="../logo/car-seat.png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "3A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="3" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            <!--<img class="seat" src="../logo/car-seat (2).png" alt="">
                                                            <img class="normal-seat" data-anim="3" src="../logo/car-seat(3).png" alt="">-->
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "4A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="4" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "5A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="5" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "6A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="6" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "7A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="7" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                        
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "8A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="8" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "9A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="9" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "10A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="10" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    
                                                
                                                </div>
                                                <div class="sieges">
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "11A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="11" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "12A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="12" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "13A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="13" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>

                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "14A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="14" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "15A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="15" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "16A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="16" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                </div>
                                                <div class="sieges">
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "17A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="17" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "18A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="18" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "19A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="19" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "20A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="20" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "21A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="21" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "22A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="22" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "23A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="23" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "24A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="24" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "25A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="25" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "26A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="26" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "27A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="27" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "28A") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="28" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <div></div>
                                            <div class="bus-maquette-right">
                                                <div class="sorti-1">
                                                    <img src="../logo/man-and-opened-exit-door.png" alt="">
                                                </div>
                                                <div class="sieges">
                                                    <div class="siege">
                                                        <?php
                                                            $isSiege = true;
                                                            foreach($sieges as $siege){
                                                                if ($siege['numero_siege'] == "1B") {
                                                                    $isSiege = false;
                                                                    break;
                                                                }

                                                            }
                                                            if ($isSiege == false) {
                                                                echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                            }else {
                                                                echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                        <img class="best-seat" data-anim="29" src="../logo/car-seat.png" alt="">';
                                                            }
                                                        ?>
                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <?php
                                                            $isSiege = true;
                                                            foreach($sieges as $siege){
                                                                if ($siege['numero_siege'] == "2B") {
                                                                    $isSiege = false;
                                                                    break;
                                                                }

                                                            }
                                                            if ($isSiege == false) {
                                                                echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                            }else {
                                                                echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                        <img class="best-seat" data-anim="30" src="../logo/car-seat.png" alt="">';
                                                            }
                                                        ?>
                                                                                                          
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "3B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="31" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "4B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="32" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "5B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="33" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "6B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="34" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "7B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="35" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "8B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="36" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "9B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="37" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "10B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="38" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                
                                                </div>
                                                <div class="sieges-mid">
                                                    <div class="sorti-2">
                                                        <img src="../logo/multiple-users-silhouette.png" alt="">
                                                    </div>
                                                    <div class="sorti-2">
                                                        <img src="../logo/man-and-opened-exit-door.png" alt="">
                                                    </div>
                                                </div>
                                                <div class="sieges">
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "11B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="39" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "12B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="40" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "13B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="41" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "14B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="42" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "15B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="43" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "16B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="44" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "17B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="45" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "18B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="46" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "19B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="47" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                            <img class="normal-seat" data-anim="47" src="../logo/car-seat(3).png" alt="">
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "20B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="48" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "21B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="49" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                    <div class="siege">
                                                        <div>
                                                            <?php
                                                                $isSiege = true;
                                                                foreach($sieges as $siege){
                                                                    if ($siege['numero_siege'] == "22B") {
                                                                        $isSiege = false;
                                                                        break;
                                                                    }

                                                                }
                                                                if ($isSiege == false) {
                                                                    echo '<img class="no-seat" src="../logo/car-seat (1).png" alt="">';
                                                                }else {
                                                                    echo '  <img class="seat" src="../logo/car-seat (2).png" alt="">
                                                                            <img class="normal-seat" data-anim="50" src="../logo/car-seat(3).png" alt="">';
                                                                }
                                                            ?>
                                                            
                                                        </div>
                                                                                                        
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    
                                    <div class="seat-select-right">
                                        <?php 
                                            $a = 1;
                                            echo '<div class="info-siege">
                                                    <div class="info-siege-top">
                                                        <div class="nbr-passager">
                                                            <h2>Passager: ' . $nbre_passager . '</h2><br>
                                                            <h2>Bus ' . $ville['depart'] . ' - ' . $ville['destination'] . '</h2>
                                                        </div>';
                                                        while ($nbre_passager > 0) {
                                                            if ($a == 1) {
                                                                echo '<div class="siege-num active">
                                                                        <h2>' . $nom[$a - 1] . ' ' . $prenom[$a - 1] . ' </h2><h2 class="visible">cliquez sur un siège</h2><h2 class="hidden">N° siège | <input class="passager" name="numSiege-' . $a . '" value="R" type="text">- <input class="price" name="price-' . $a . '" value="0" type="text"> Fcfa</h2>
                                                                    </div>';
                                                            }else {
                                                                echo '<div class="siege-num">
                                                                        <h2>' . $nom[$a - 1] . ' ' . $prenom[$a - 1] . ' </h2><h2 class="visible">cliquez sur un siège</h2><h2 class="hidden">N° siège | <input class="passager" name="numSiege-' . $a . '" value="R" type="text">- <input class="price" name="price-' . $a . '" value="0" type="text"> Fcfa</h2>
                                                                    </div>';
                                                            }
                                                            
                                                            $nbre_passager--;
                                                            $a++;
                                                        }
                                        ?>
                                            
                                                        
                                                    

                                        <!---       <div class="siege-num active">
                                                        <h2>Jose </h2><h2 class="visible">cliquez sur un siège</h2><h2 class="hidden">N° siège | <input class="passager" name="numSiege-1" value="1A" type="text">- <input class="price" name="price-1" value="0" type="text"> Fcfa</h2>
                                                    </div>
                                                    <div class="siege-num">
                                                        <h2>Balmain Kos </h2><h2 class="visible">cliquez sur un siège</h2><h2 class="hidden">N° siège | <input class="passager" name="numSiege-1" value="1A" type="text">- <input class="price" name="price-1" value="0" type="text"> Fcfa</h2>
                                                    </div>
                                                    <div class="siege-num">
                                                        <h2>tchoko phanuel </h2><h2 class="visible">cliquez sur un siège</h2><h2 class="hidden">N° siège | <input class="passager" name="numSiege-1" value="1A" type="text">- <input class="price" name="price-1" value="0" type="text"> Fcfa</h2>
                                                    </div>  --->
                                                </div>
                                            </div>
                                            <div class="info-prix">
                                                <h2>Total sièges <span>500 Fcfa</span></h2>
                                            </div>
                                            <div class="seat-button">
                                                <input  type="submit"  value="Valider" class="valider">
                                            </div>
                                        
                                        
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                </div>
            </div>
            
            
                                        
            <div></div>

        </div>
    </form>    
    <?php
        
        





                echo '<script>
                    //  sélectionner un siège
                    const bestSeats = document.querySelectorAll(\'.recap-heure .date .seat-select .sieges .best-seat\');
                    const normalSeats = document.querySelectorAll(\'.recap-heure .date .seat-select .sieges .normal-seat\'); 
                    const siegeNums = document.querySelectorAll(\'.seat-select-right .info-siege .info-siege-top .siege-num\'); 
                    const hiddens = document.querySelectorAll(\'.seat-select-right .info-siege .info-siege-top .siege-num .hidden\');
                    const visibles = document.querySelectorAll(\'.seat-select-right .info-siege .info-siege-top .siege-num .visible\');
                    const info = document.querySelector(\'.seat-select-right .info-siege .info-siege-top .siege-num input\');
                    const numSiege = document.querySelectorAll(\'.seat-select-right .info-siege .info-siege-top .siege-num input.passager\');
                    const price = document.querySelectorAll(\'.seat-select-right .info-siege .info-siege-top .siege-num input.price\');
                    const validated =  document.querySelector(\'.validation .validated\')
                    let index = 0;
                    let index_2 = 0;
                    var clicked = [];
                    var selected = [];

                    for (let index = 0; index < 3; index++) {
                        selected[index] = "";
                    }
                    
                    
                    
                    //selection des sièges les plus chère
                    bestSeats.forEach(bestSeat => {
                        bestSeat.addEventListener(\'click\', () => {
                            index = bestSeat.getAttribute(\'data-anim\');
                            if (clicked.length < 7) {
                                if(bestSeat.classList.contains(\'active\')){
                                    bestSeat.classList.remove(\'active\');
                                    clicked = clicked.filter(item => item !== index);
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\');
                                            price[i].classList.remove(\'active\');
                                        }
                                        
            
                                    }
                                    for (let i = 0; i < selected.length; i++) {
                                        if(selected[i] == index){
                                            siegeNums[i].classList.add(\'active\');
                                            numSiege[i].classList.add(\'active\');
                                            price[i].classList.add(\'active\');
                                            hiddens[i].classList.remove(\'active\');
                                            visibles[i].classList.remove(\'active\');
                                            break;
                                        }
                                        
                            
                                    }
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){ 
                                            selected[i] = "";
                                            if (clicked.length > 0) {
                                                validated.value = "Continuer avec choix";
                                            }else{
                                                validated.value = "Continuer sans choix";
                                            }
                                            
                                            price[i].value = 0; //passing the user selected price data in texfield
                                            numSiege[i].value = "R"; //passing data in textfield
                                            //clicked[i] = "";
                                        }
                            

                                    }
                                }else{
                                    bestSeat.classList.add(\'active\');
                                    clicked.push(bestSeat.getAttribute(\'data-anim\'));
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            
                                            if (hiddens[i].classList.contains(\'active\')) {
                                                for (let a = 0; a < normalSeats.length; a++) {
                                                    if(normalSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                        normalSeats[a].classList.remove(\'active\'); 
                                                    }
                                                    
                                
                                                }
                                                for (let a = 0; a < bestSeats.length; a++) {
                                                    if(bestSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                        bestSeats[a].classList.remove(\'active\');
                                                    }
                                                    
                                                    
                                                }
                                                
                                                
                                                //clicked[i] = index;
                                                
                                            }
                                            selected[i] = index;
                                            price[i].value = 500; //passing the user selected price data in texfield 
                                            if(index < 29){
                                                numSiege[i].value = index + "A";
                                            }else{
                                                var start = 1;
                                                for (let b = 29; b < 50; b++) {
                                                    if(b == index){
                                                        numSiege[i].value = start + "B";
                                                        break;
                                                    }
                                                    start++;
                                                }
                                            }
                                            validated.value = "Continuer avec choix";
                                            if (hiddens[i].classList.contains(\'active\')){
                                                for (let a = 0; a < selected.length; a++) {
                                                    for (let b = 0; b < clicked.length; b++) {
                                                        if (clicked[b] == selected[a]) {
                                                            clicked = clicked.filter(item => item !== clicked[b-1]);
                                                        }
                                                        
                                                    }
                                                    
                                                }
                                            }
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\');
                                            price[i].classList.remove(\'active\');
                                            hiddens[i].classList.add(\'active\');
                                            visibles[i].classList.add(\'active\');
                                            if (siegeNums[i+1] == undefined) {
                                                siegeNums[0].classList.add(\'active\');
                                                numSiege[0].classList.add(\'active\');
                                                price[0].classList.add(\'active\');
                                            }else{
                                                siegeNums[i+1].classList.add(\'active\');
                                                numSiege[i+1].classList.add(\'active\');
                                                price[i+1].classList.add(\'active\');
                                            } 
                                            
                                            
                                            //selected.push(index);
                                            break; 
                                        }
                                        
                            
                                    }
                                }
                                
                            }else{
                                
                                if(bestSeat.classList.contains(\'active\')){
                                    bestSeat.classList.remove(\'active\');
                                    clicked = clicked.filter(item => item !== index);
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\'); 
                                            price[i].classList.remove(\'active\'); 
                                        }
                                        
            
                                    }
                                    for (let i = 0; i < selected.length; i++) {
                                        if(selected[i] == index){
                                            siegeNums[i].classList.add(\'active\');
                                            numSiege[i].classList.add(\'active\'); 
                                            price[i].classList.add(\'active\'); 
                                            hiddens[i].classList.remove(\'active\');
                                            visibles[i].classList.remove(\'active\');
                                        }
                                        
                            
                                    }
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            //clicked[i] = ""; 
                                            selected[i] = "";
                                            if (clicked.length > 0) {
                                                validated.value = "Continuer avec choix";
                                            }else{
                                                validated.value = "Continuer sans choix";
                                            }
                                            price[i].value = 0; //passing the user selected price data in texfield
                                            numSiege[i].value = "R"; //passing data in textfield
                                        }
                                        
                                        
            
                                    }
                                    
                                }else{
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            //clicked[i] = index;
                                            
                                            for (let a = 0; a < normalSeats.length; a++) {
                                                if(normalSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                    normalSeats[a].classList.remove(\'active\'); 
                                                }
                                                
                            
                                            }
                                            for (let a = 0; a < bestSeats.length; a++) {
                                                if(bestSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                    bestSeats[a].classList.remove(\'active\');
                                                }
                                                    
                                                
                                            }
                                            selected[i] = index;
                                            price[i].value = 500; //passing the user selected price data in texfield
                                            if(index < 29){
                                                numSiege[i].value = index + "A";
                                            }else{
                                                var start = 1;
                                                for (let b = 29; b < 50; b++) {
                                                    if(b == index){
                                                        numSiege[i].value = start + "B";
                                                        break;
                                                    }
                                                    start++;
                                                }
                                            }
                                            validated.value = "Continuer avec choix";
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\'); 
                                            price[i].classList.remove(\'active\'); 
                                            if (siegeNums[i+1] == undefined) {
                                                siegeNums[0].classList.add(\'active\');
                                                numSiege[0].classList.add(\'active\');
                                                price[0].classList.add(\'active\');
                                            }else{
                                                siegeNums[i+1].classList.add(\'active\');
                                                numSiege[i+1].classList.add(\'active\');
                                                price[i+1].classList.add(\'active\');
                                            } 
                                            //selected.push(index_2);
                                            break; 
                                        }
                                        
                            
                                    }
                                    bestSeat.classList.add(\'active\');
                                    clicked.push(bestSeat.getAttribute(\'data-anim\'));
                                    
                                    
                                }
                                
                                
                                
                            }
            
                            console.log(selected);
                            console.log(clicked);
                            
            
                            
                            
                        })
                    })
                    //selection des sièges les moins cher
                    normalSeats.forEach(normalSeat => {
                        normalSeat.addEventListener(\'click\', () => {
                            index_2 = normalSeat.getAttribute(\'data-anim\');
                            if (clicked.length < 7) {
                                if(normalSeat.classList.contains(\'active\')){
                                    normalSeat.classList.remove(\'active\');
                                    clicked = clicked.filter(item => item !== index_2);
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\'); 
                                            price[i].classList.remove(\'active\'); 
                                        }
                                        
            
                                    }
                                    for (let i = 0; i < selected.length; i++) {
                                        if(selected[i] == index_2){
                                            siegeNums[i].classList.add(\'active\');
                                            numSiege[i].classList.add(\'active\');
                                            price[i].classList.add(\'active\');
                                            hiddens[i].classList.remove(\'active\');
                                            visibles[i].classList.remove(\'active\');
                                        }
                                        
                            
                                    }
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            //clicked[i] = ""; 
                                            selected[i] = "";
                                            if (clicked.length > 0) {
                                                validated.value = "Continuer avec choix";
                                            }else{
                                                validated.value = "Continuer sans choix";
                                            }
                                            price[i].value = 0; //passing the user selected price data in texfield
                                            numSiege[i].value = "R"; //passing data in textfield
                                        }
                                        
                                        
            
                                    }
                                    
                                }else{
                                    normalSeat.classList.add(\'active\');
                                    clicked.push(normalSeat.getAttribute(\'data-anim\'));
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            if (hiddens[i].classList.contains(\'active\')) {
                                                for (let a = 0; a < normalSeats.length; a++) {
                                                    if(normalSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                        normalSeats[a].classList.remove(\'active\'); 
                                                    }
                                                    
                                
                                                }
                                                for (let a = 0; a < bestSeats.length; a++) {
                                                    if(bestSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                        bestSeats[a].classList.remove(\'active\');
                                                    }
                                                    
                                                    
                                                }
                                                //clicked[i] = index_2;
                                                
                                                //clicked = clicked.filter(item => item !== clicked[i]);
                                                //selected = selected.filter(item => item !== selected[i]);
                                            }
                                            selected[i] = index_2;
                                            price[i].value = 300; //passing the user selected price data in texfield
                                            if(index_2 < 29){
                                                numSiege[i].value = index_2 + "A";
                                            }else{
                                                var start = 1;
                                                for (let b = 29; b < 50; b++) {
                                                    if(b == index_2){
                                                        numSiege[i].value = start + "B";
                                                        break;
                                                    }
                                                    start++;
                                                }
                                            }
                                            validated.value = "Continuer avec choix";
                                            if (hiddens[i].classList.contains(\'active\')){
                                                for (let a = 0; a < selected.length; a++) {
                                                    for (let b = 0; b < clicked.length; b++) {
                                                        if (clicked[b] == selected[a]) {
                                                            clicked = clicked.filter(item => item !== clicked[b-1]);
                                                        }
                                                        
                                                    }
                                                    
                                                }
                                            }
                                            hiddens[i].classList.add(\'active\');
                                            visibles[i].classList.add(\'active\');
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\'); 
                                            price[i].classList.remove(\'active\'); 
                                            if (siegeNums[i+1] == undefined) {
                                                siegeNums[0].classList.add(\'active\');
                                                numSiege[0].classList.add(\'active\');
                                                price[0].classList.add(\'active\');
                                            }else{
                                                siegeNums[i+1].classList.add(\'active\');
                                                numSiege[i+1].classList.add(\'active\');
                                                price[i+1].classList.add(\'active\');
                                            } 
                                            
                                            //selected.push(index_2);
                                            break; 
                                        }
                                        
                            
                                    }
                                    
                                }
                            }else{
                            
                                
                                if(normalSeat.classList.contains(\'active\')){
                                    normalSeat.classList.remove(\'active\');
                                    clicked = clicked.filter(item => item !== index_2);
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\'); 
                                            price[i].classList.remove(\'active\'); 
                                        }
                                        
            
                                    }
                                    for (let i = 0; i < selected.length; i++) {
                                        if(selected[i] == index_2){
                                            siegeNums[i].classList.add(\'active\');
                                            numSiege[i].classList.add(\'active\');
                                            price[i].classList.add(\'active\');
                                            hiddens[i].classList.remove(\'active\');
                                            visibles[i].classList.remove(\'active\');
                                        }
                                        
                            
                                    }
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            //clicked[i] = ""; 
                                            selected[i] = "";
                                            price[i].value = 0; //passing the user selected price data in texfield
                                            numSiege[i].value = "R"; //passing data in textfield
                                            if (clicked.length > 0) {
                                                validated.value = "Continuer avec choix";
                                            }else{
                                                validated.value = "Continuer sans choix";
                                            }
                                        }
                                        
                                        
            
                                    }
                                }else{
                                    for (let i = 0; i < siegeNums.length; i++) {
                                        if(siegeNums[i].classList.contains(\'active\')){
                                            for (let a = 0; a < normalSeats.length; a++) {
                                                if(normalSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                    normalSeats[a].classList.remove(\'active\'); 
                                                }
                                                
                            
                                            }
                                            for (let a = 0; a < bestSeats.length; a++) {
                                                if(bestSeats[a].getAttribute(\'data-anim\') == selected[i]){
                                                    bestSeats[a].classList.remove(\'active\');
                                                }
                                                    
                                                
                                            }
                                            //clicked[i] = index;
                                            selected[i] = index_2;
                                            price[i].value = 300; //passing the user selected price data in texfield
                                            if(index_2 < 29){
                                                numSiege[i].value = index_2 + "A";
                                            }else{
                                                var start = 1;
                                                for (let b = 29; b < 50; b++) {
                                                    if(b == index_2){
                                                        numSiege[i].value = start + "B";
                                                        break;
                                                    }
                                                    start++;
                                                }
                                            }
                                            validated.value = "Continuer avec choix";
                                            clicked = clicked.filter(item => item !== clicked[i]);
                                            //selected = selected.filter(item => item !== selected[i]);
                                            siegeNums[i].classList.remove(\'active\'); 
                                            numSiege[i].classList.remove(\'active\'); 
                                            price[i].classList.remove(\'active\'); 
                                            if (siegeNums[i+1] == undefined) {
                                                siegeNums[0].classList.add(\'active\');
                                                numSiege[0].classList.add(\'active\');
                                                price[0].classList.add(\'active\');
                                            }else{
                                                siegeNums[i+1].classList.add(\'active\');
                                                numSiege[i+1].classList.add(\'active\');
                                                price[i+1].classList.add(\'active\');
                                            } 
                                            //selected.push(index_2);
                                            break; 
                                        }
                                        
                            
                                    }
                                    normalSeat.classList.add(\'active\');
                                    clicked.push(normalSeat.getAttribute(\'data-anim\'));
                                    
                                }
                                
                                
                                
                            }
                            
                            console.log(selected);
                            console.log(clicked);
                            
                            
                            
                        })
                    })
                    //selection d\'un passager 
                    siegeNums.forEach(siegeNum => {
                        siegeNum.addEventListener(\'click\', () => {
                            if (siegeNum.classList.contains(\'active\')) {
                                
                            }else{
                                for (let i = 0; i < siegeNums.length; i++) {
                                    if(siegeNums[i].classList.contains(\'active\')){
                                        siegeNums[i].classList.remove(\'active\'); 
                                        numSiege[i].classList.remove(\'active\'); 
                                        price[i].classList.remove(\'active\'); 
                                        break; 
                                    }
                                    
                        
                                }
                                
                                siegeNum.classList.add(\'active\');

                                for (let i = 0; i < siegeNums.length; i++) {
                                    if(siegeNums[i].classList.contains(\'active\')){ 
                                        numSiege[i].classList.add(\'active\'); 
                                        price[i].classList.add(\'active\'); 
                                        break; 
                                    }
                                    
                        
                                }
                            }
                        })
                    })
            
                        
                </script>';

                                            

                                    
                            

                                    
        
    ?>

          
                        
                    

        
    
</body>

</html>