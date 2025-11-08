<?php
    $depart = $destination = $date = $nbre_passager = $messageError = "";

    if(!empty($_POST)){
        $depart = checkInput($_POST['depart']);
        $destination = checkInput($_POST['destination']);
        $date = checkInput($_POST['date']);

        // Conversion dd/mm/YYYY → YYYY-mm-dd
        if (strpos($date, '/')) { 
            $d = DateTime::createFromFormat('d/m/Y', $date);
            if ($d !== false) {
                $date = $d->format('Y-m-d');
            }
        }

        $nbre_passager = checkInput($_POST['nbre_passager']);
        $isSuccess = true;

        if (empty($depart)) {
            $isSuccess = false;
        }
        if (empty($destination)) {
            $isSuccess = false;
        }
        if (empty($date)) {
            $isSuccess = false;
        }
        if(empty($nbre_passager)){
            $isSuccess = false;
        }
        if ($isSuccess) {
            header('location: trajet.php?depart='.$depart.'&destination='.$destination.'&date='.$date.'&nbre_passager='.$nbre_passager);
        }else {
            $messageError="<p>Veuillez remplir tous les champs SVP!</p>";
        }
        
        
        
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
    <link rel="stylesheet" href="../acceuilss.css">
    <script src="https://kit.fontawesome.com/cb3ea4ee00.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


</head>

<body>
    <header>
        <div class="logo">
            <img class="mylogo" src="../logo/1-removebg-preview.png" alt="">
        </div>
        <ul class="menu">
            <li><a href="#">Acceuil</a></li>
            <li><a href="#a-propos">à propos</a></li>
            <li><a href="#popular-destination">Destination</a></li>
            <li><a href="#contact">Contact</a></li>
            <?php
                if (isset($_COOKIE["type_client"])) {
                    if ($_COOKIE["type_client"] == "admin") {
                        echo "<li><a href='#'>Admin</a></li>";
                    }
                }
            ?>

        </ul>
        
        <div class="avatar">
            <img src="../images/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg" class="user-img"  alt="" onclick="toggleMenu()">
            <i style="margin-left: 15px; font-size: 15px; position: absolute; margin-top: 20px; cursor: pointer;" class="fa-solid fa-chevron-down" onclick="toggleMenu()"></i>
        </div>

        <div class="sub-menu-wrap" id="subMenu">
            <div class="sub-menu">
                <?php
                    if (isset($_COOKIE["type_client"])) {
                        echo "<div class='user-info'>
                                <img src='../images/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg' alt=''>
                                <h2>" . $_COOKIE["nom"] . "</h2>
                            </div>
                            <hr>
                            <a href='mes tickets.php' class='sub-menu-link'>
                                <img src='../images/' alt=''>
                                <p>Mes tickets</p>
                                <span>></span>
                            </a>
                            <a href='paiement&remboursement.html' class='sub-menu-link'>
                                <img src='../images/' alt=''>
                                <p>paiements et remboursements</p>
                                <span>></span>
                            </a>
                            <a href='#' class='sub-menu-link'>
                                <img src='../images/' alt=''>
                                <p>Deconnexion</p>
                                <span>></span>
                            </a>";
                    }else {
                        echo "<div class='user-info'>
                                <img src='../images/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg' alt=''>
                                <h2>Inconnu</h2>
                            </div>
                            <hr>
                            <a href='formulaire.php' class='sub-menu-link'>
                                <img src='../images/' alt=''>
                                <p>connexion</p>
                                <span>></span>
                            </a>
                            <a href='paiement&remboursement.html' class='sub-menu-link'>
                                <img src='../images/' alt=''>
                                <p>paiements et remboursements</p>
                                <span>></span>
                            </a>";
                    }
                ?>
              <!--  <div class="user-info">
                    <img src="../images/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg" alt="">
                    <h2>Orock Austin</h2>
                </div>
                <hr>
                <a href="formulaire.php" class="sub-menu-link">
                    <img src="../images/" alt="">
                    <p>connexion</p>
                    <span>></span>
                </a>
                <a href="#" class="sub-menu-link">
                    <img src="../images/" alt="">
                    <p>Modifier mon profil</p>
                    <span>></span>
                </a>
                <a href="#" class="sub-menu-link">
                    <img src="../images/" alt="">
                    <p>Mes tickets</p>
                    <span>></span>
                </a>
                <a href="#" class="sub-menu-link">
                    <img src="../images/" alt="">
                    <p>paiements et remboursements</p>
                    <span>></span>
                </a>
                <a href="#" class="sub-menu-link">
                    <img src="../images/" alt="">
                    <p>Deconnexion</p>
                    <span>></span>
                </a>--->
            </div>
        </div>
        <div class="responsive-menu"></div>
    </header>
    <!--acceuil section-->
    <section id="home">
        <h2>nous suivre</h2>
        <h4>voyagez en sécurité </h4>
        <p>Voyager moins cher et plus confortable en partageant le siège des millers de personne sympathique et accceuillant</p>
        <p> Entrez votre ville de départ, votre ville de destination, la date et c'est parti !</p>
        <a href="#" class="btn-reservation home-btn">Comment réserver</a>
        <div class="find_trip">
            <form action="index.php" method="post">
                <div class="search-input">
                    <?php echo $messageError; ?>
                    <input id="depart" name="depart" autocomplete="off" type="text" placeholder="Départ">
                    <div class="autocom-box">
                        <li>Douala</li>
                        <li>Yaounde </li>
                        <li>Maroua</li>
                        <li>Bertoua</li>
                        <li>Garoua</li>
                    </div>

                </div>
                <div class="search-input_2">
                    <input id="destination" name="destination" autocomplete="off" type="text" placeholder="Destination">
                    <div class="autocom-box_2">
                        <li>Douala</li>
                        <li>Yaounde </li>
                        <li>Maroua</li>
                        <li>Bertoua</li>
                        <li>Garoua</li>
                    </div>

                </div>
                <div class="search-date">
                    <div class="date-input">
                        
                        <input id="date" name="date" class="form-control" type="text" placeholder="Date">
                    </div>
                    <div onclick="changerNombrePassager()" class="nombrePassager">
                        <img src="../logo/user.png" alt=""> <input id="passager" name="nbre_passager" value="01" type="text">
                    </div>
                    <div class="sub-menu-passager">
                        <div class="wrapper">
                            <h3>Nombre de passager(s)</h3>
                            
                            <div class="numero">
                                <span class="minus"><i class="fa-regular fa-circle-minus active"></i></span>
                                <span class="num">01</span>
                                <span class="plus"><i class="fa-regular fa-circle-plus"></i></span>
                            </div>

                            <div onclick="nbrePassager(); changerNombrePassager()" class="valider">
                                <div class="valider_content"><h3>valider</h3></div> 
                            </div>
                            
                        </div>
                    </div>               
                </div>        
               
                <div class="button-absolute">
                    <input  type="submit" id="recherche" value="Rechercher" name="recherche" class="button-form">
                </div>
               
             

            </form>

        </div>
    </section>
    <!--Top trajet-->
    <section id="top-trajet">
        <h1 class="title">Trajet les plus recherché</h1>
        <div class="trajets">
            <div class="trajet">
                <div class="trajet-ville">
                    <h2>Douala - Yaounde</h2><br>
                    <h3>classic</h3>
                </div>
                <h2 class="price">4000 Fcfa</h2>
            </div>
            <div class="trajet">
                <div class="trajet-ville">
                    <h2>Douala - limbe</h2><br>
                    <h3>classic</h3>
                </div>
                <h2 class="price">3000 Fcfa</h2>
            </div>
            <div class="trajet">
                <div class="trajet-ville">
                    <h2>Maroua - Garoua</h2><br>
                    <h3>classic</h3>
                </div>
                <h2 class="price">2000 Fcfa</h2>
            </div>
            <div class="trajet">
                <div class="trajet-ville">
                    <h2>kribi - Limbe</h2><br>
                    <h3>classic</h3>
                </div>
                <h2 class="price">4000 Fcfa</h2>
            </div>
            <div class="trajet">
                <div class="trajet-ville">
                    <h2>Bafoussam - Douala</h2><br>
                    <h3>classic</h3>
                </div>
                <h2 class="price">3000 Fcfa</h2>
            </div>
            <div class="trajet">
                <div class="trajet-ville">
                    <h2>Ngaoundere - Bertoua</h2><br>
                    <h3>classic</h3>
                </div>
                <h2 class="price">2000 Fcfa</h2>
            </div>
        </div>
        
        

    </section>

    <!--A propos section-->
    <section id="a-propos">
        <h1 class="title">à propos</h1>
        <div class="img-desc">
            <div class="left">
                <video src="../images/video.mp4" autoplay loop></video>
            </div>
            

            <div class="right">
                <h3>Lorem, ipsum dolor sit amet consectetur adipisicing </h3>
                <p>elit. Totam, minus! Nihil, nulla? Perspiciatis voluptates maiores aperiam nam veritatis, nostrum nesciunt eligendi vero dicta iste odit! Quasi eius tempora harum at.</p>
                <a href="#">lire plus</a>
            </div>
        </div>
        

    </section>

    <!--section destination-->
    <section id="popular-destination">
        <h1 class="title">destinations populaire</h1>
        <div class="content">
            <!-- box -->
            <div class="box">
                <img src="../images/DLA-ROND-POINT.jpg  " alt="">
                <div class="content">
                    
                        <h4>Douala, capitale économique</h4>
                        
                </div>
            </div>
            <!-- box -->
             <!-- box -->
             <div class="box">
                <img src="../images/IMG-20220516-WA0068.jpg  " alt="">
                <div class="content">
                    <div>
                        <h4>Trajet vers Yaoundé</h4>
                    </div>
                </div>
            </div>
            <!-- box -->
             <!-- box -->
             <div class="box">
                <img src="../images/hotel-taz-kribi-cameroun-pieds.jpg" alt="">
                <div class="content">
                    <div>
                        <h4>Kribi, le charme des plages :)</h4>
                    </div>
                </div>
            </div>
            <!-- box -->
            <!-- box -->
            <div class="box">
                <img src="../images/bafoussam-entree-780x470-1.jpg" alt="">
                <div class="content">
                    <div>
                        <h4>Baffoussam, ou bien mangé</h4>
                    </div>
                </div>
            </div>
            <!-- box -->
            <!-- box -->
            <div class="box">
                <img src="../images/A_street_in_Maroua.jpg" alt="">
                <div class="content">
                    <div>
                        <h4>Maroua, vallée du killichi</h4>
                    </div>
                </div>
            </div>
            <!-- box -->

        </div>
    </section>
    <!-- contact section -->
    <section id="contact">
        <h1 class="title">Contact</h1>
        <form action="">
            <div class="left-right">
                <div class="left">
                    <label for="">Nom Complet</label>
                    <input type="text">
                    <h4 class="error">entrez votre nom svp!</h4>
                    <label for="">Objet</label>
                    <input type="text">
                    <h4 class="error">entrez la raison de votre messade svp!</h4>
                    <label for="">E-mail</label>
                    <input type="text">
                    <h4 class="error">entrez votre Email svp!</h4>
                    <label for="">Message</label>
                    <textarea name="" id="" cols="30" rows="10"></textarea>
                    <h4 class="error">entrez votre message svp!</h4>
                </div>
                <div class="right">
                    <label for="">Numéro</label>
                    <input type="text">
                    <h4 class="error">entrez votre nom svp!</h4>
                    <label for="">Date</label>
                    <input type="date">
                    <h4 class="error">entrez votre nom svp!</h4>
                    <label for="">Autre Détails</label>
                    <input type="text">
                    <h4 class="error">entrez votre nom svp!</h4>
                    <label for="">Adresse</label>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.942058612739!2d9.803471214704347!3d4.032245748213581!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10610d2bc25fa5a9%3A0x9e1a1bdb0d6dc300!2sPACIFIC%20Expert%20Voyages!5e0!3m2!1sfr!2scm!4v1665988343353!5m2!1sfr!2scm" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <button>Envoyer</button>
        </form>
    </section> 

    <footer>
        <p>Réalisé par <span>Nom Société</span> | tous les droits réservés.</p>
    </footer>
    


    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    
    <script src="../js/suggestions.js"></script>
    <script src="../js/script.js"></script>

</body>

</html>