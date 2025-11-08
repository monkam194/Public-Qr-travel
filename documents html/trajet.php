<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nomAgence</title>
    <link rel="stylesheet" href="../css/trajetss.css">
    <script src="https://kit.fontawesome.com/cb3ea4ee00.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


</head>

<body>
   
    <header>
        <div class="boite">
            <div class="elements">
                <h2>Modifiez votre recherche</h2>
                <div class="find_trip">
                    <form action="trajet.php" method="GET">
                        <div class="search-input">
                            <input id="depart" autocomplete="off" type="text" placeholder="Départ">
                            <div class="autocom-box">
                                <li>Douala</li>
                                <li>Yaounde </li>
                                <li>Maroua</li>
                                <li>Bertoua</li>
                                <li>Garoua</li>
                            </div>
        
                        </div>
                        <div class="search-input_2">
                            <input id="destination" type="text" autocomplete="off" placeholder="Destination">
                            <div class="autocom-box_2">
                                <li>Douala</li>
                                <li>Yaounde </li>
                                <li>Maroua</li>
                                <li>Bertoua</li>
                                <li>Garoua</li>
                            </div>
        
                        </div>
                        <div class="search-date_2">
                            <div class="date-input">
                                <input id="date" class="form-control" type="datetime" placeholder="Date">
                            </div>
                            <div onclick="changerNombrePassager_2()" class="nombrePassager_2">
                                <img src="../logo/user.png" alt=""> <input id="passager-responsive" value="01" type="text">
                            </div>
                            <div class="sub-menu-passager_2">
                                <div class="wrapper_2">
                                    <h3>Nombre de passager(s)</h3>
                                    
                                    <div class="numero_2">
                                        <span class="minus_2"><i class="fa-regular fa-circle-minus active"></i></span>
                                        <span class="num_2">01</span>
                                        <span class="plus_2"><i class="fa-regular fa-circle-plus"></i></span>
                                    </div>
        
                                    <div onclick="nbrePassager_2(); changerNombrePassager_2()" class="valider_2">
                                        <div class="valider_content_2"><h3>valider</h3></div> 
                                    </div>
                                    
                                </div>
                            </div>               
                        </div>       
                        <div class="button-absolute">
                            <input  type="submit" id="recherche" value="Rechercher" name="recherche" class="button-form">
                        </div>      
                       
                     
        
                    </form>
                    
                </div>
            </div>
            <img onclick="afficher()" src="../logo/cancel.png" class="close" alt="">
        </div>
        <div class="logo">
            <img class="mylogo" src="../logo/1-removebg-preview.png" alt="">
        </div>
        <div onclick="afficher()" class="box">
            <div class="search-box">
                <div class="input">
                    <h3>changer de trajet...</h3>
                </div>
                <i class="fas fa-search"></i>
            </div>
        </div>
        <div class="find_trip">
            <form action="trajet.php" method="GET">
                <div class="search-input_3">
                    <input id="depart_2" type="text" name="depart" autocomplete="off" placeholder="Départ">
                    <div class="autocom-box_3">
                        <li>Douala</li>
                        <li>Yaounde </li>
                        <li>Maroua</li>
                        <li>Bertoua</li>
                        <li>Garoua</li>
                    </div>

                </div>
                <div class="search-input_4">
                    <input id="destination_2" type="text" name="destination" autocomplete="off" placeholder="Destination">
                    <div class="autocom-box_4">
                        <li>Douala</li>
                        <li>Yaounde </li>
                        <li>Maroua</li>
                        <li>Bertoua</li>
                        <li>Garoua</li>
                    </div>

                </div>
                <div class="search-date">
                    <div class="date-input">
                        <input id="date" class="form-control" name="date" type="datetime" placeholder="Date">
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
                    <input  type="submit" id="recherche" value="Rechercher" class="button-form">
                </div>            
               
             

            </form>

        </div>
        
        <div class="avatar">
            <img src="../images/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg" class="user-img"  alt="" onclick="toggleMenu()">
            <i  class="fa-solid fa-chevron-down" onclick="toggleMenu()"></i>
        </div>

        <div class="sub-menu-wrap" id="subMenu">
            <div class="sub-menu">
                <div class="user-info">
                    <img src="../images/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg" alt="">
                    <h2>Orock Austin</h2>
                </div>
                <hr>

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
                </a>
            </div>
        </div>
        <div class="responsive-menu"></div>
        <?php
            if (!empty($_GET['depart'])) {
                $depart = checkInput($_GET['depart']);
            }
            if (!empty($_GET['destination'])) {
                $destination = checkInput($_GET['destination']);
            }
            if (!empty($_GET['date'])) {
                $date = checkInput($_GET['date']);
            }
            if (!empty($_GET['nbre_passager'])) {
                $nbr_passager = checkInput($_GET['nbre_passager']);
            }

            function checkInput($data){
                $data = trim($data);
                $data = stripslashes($data);
                $data = htmlspecialchars($data);
                return $data;
            }
            require '../admin/database.php';
            echo '<nav>
                    <ul id="mainNav">';
            $db = Database::connect();
            $statement = $db->query('SELECT * FROM classe_categories');
            $categories = $statement->fetchAll();
            foreach($categories as $category){
                if($category['id'] == '1'){
                    echo '<li class="onglet active" data-anim="' . $category['id'] . '">
                            <a href="#">' . $category['nom'] . '</a>
                          </li>';
                }else{
                    echo '<li class="onglet" data-anim="' . $category['id'] . '">
                            <a href="#">' . $category['nom'] . '</a>
                          </li>';
                }
            }
            echo    '</ul>
                  </nav>
            </header>
            <div class="container ">
                <!--- left-sidebar -->
                <div class="setting">
                    <div class="setting-heure">
                    <h1>Heure de départ</h1>
                    <div class="heure">
                        <h2>Avant 06h:00</h2>
                        <input type="radio" class="onglet" data-anim="4" name="heure">
                        <span></span>
                </div>
                <div class="heure">
                    <h2>06h:00 - 12h:00</h2>
                    <input type="radio" class="onglet" data-anim="5" name="heure">
                    <span></span>
                </div>
                <div class="heure">
                    <h2>12h:01 - 18h:00</h2>
                    <input type="radio" class="onglet" data-anim="6" name="heure">
                    <span></span>
                </div>
                <div class="heure">
                    <h2>Après 18h:00</h2>
                    <input type="radio" class="onglet" data-anim="7" name="heure">
                    <span></span>
                </div>
            </div>
            <h1>Statut</h1>';
            foreach($categories as $category){
               if($category['id'] == '3'){
                echo '<div class="statut">
                        <h2>' . $category['nom'] . '</h2>
                        <input type="radio" class="onglet" data-anim="' . $category['id'] . '" name="statut">
                        <span></span>
                      </div>';
                }else if($category['id'] == '2'){
                    echo '<div class="statut">
                            <h2>' . $category['nom'] . '</h2>
                            <input type="radio" class="onglet" data-anim="' . $category['id'] . '" name="statut">
                            <span></span>
                          </div>';
                }
            };
            echo '</div>';
            echo '<!--- right-sidebar -->     

                  <div class="trajet">
                    <h1>Aujourd\'hui</h1>
                    <h3>Maroua - Douala</h3>
                    <!-- tous les trajet disponible ---> ';
            foreach($categories as $category){
                if($category['id'] == '1'){
                    echo '<div class="contenu activeContenu" data-anim="' . $category['id'] . '">';
                    $statement = $db->prepare('SELECT trajets.id, trajets.depart, trajets.destination, trajets.quartier_depart, trajets.quartier_arrive, trajets.date, trajets.heure_depart, trajets.minute_depart, trajets.heure_arrive, trajets.minute_arrive, trajets.nbre_jour, trajets.prix, trajets.vehicule, classe_categories.nom AS category  FROM trajets LEFT JOIN classe_categories ON trajets.classe_category = classe_categories.id WHERE depart = ? AND destination = ? AND date = ? AND place_dispo >= ?');
                    $statement->execute(array($depart, $destination, $date, $nbr_passager));
                }else{
                    echo '<div class="contenu" data-anim="' . $category['id'] . '">';
                    $statement = $db->prepare('SELECT trajets.id, trajets.depart, trajets.destination, trajets.quartier_depart, trajets.quartier_arrive, trajets.date, trajets.heure_depart, trajets.minute_depart, trajets.heure_arrive, trajets.minute_arrive, trajets.nbre_jour, trajets.prix, trajets.vehicule, classe_categories.nom AS category  FROM trajets LEFT JOIN classe_categories ON trajets.classe_category = classe_categories.id WHERE classe_category = ? AND depart = ? AND destination = ? AND date = ? AND place_dispo >= ?');
                    $statement->execute(array($category['id'], $depart, $destination, $date, $nbr_passager));
                }
                
                
                while ($trajet = $statement->fetch()) {

                    echo '  <a href="info-passager.php?id=' . $trajet['id'] . '&nbre_passager=' . $nbr_passager .'">
                                <div class="post-container" >
                                    <div class="user-info">
                                        <div class="user-trajet">
                                            <div class="timelaps">
                                                <div class="first-timelaps"><h2>' . substr(str_repeat(0, 2).$trajet['heure_depart'], - 2) . ':' . substr(str_repeat(0, 2).$trajet['minute_depart'], - 2) . '</h2> <br><h3>';
                                                if($trajet['nbre_jour'] == 0){
                                                    echo  $trajet['heure_arrive'] - $trajet['heure_depart'] . 'h';
                                                    if($trajet['minute_arrive'] > $trajet['minute_depart']){
                                                        echo  $trajet['minute_arrive'] - $trajet['minute_depart'] ;
                                                    }else{
                                                        echo $trajet['minute_depart'] - $trajet['minute_arrive'] ;
                                                    } 
                                                }else{
                                                    echo  $trajet['nbre_jour'] . 'J';
                                                } 
                                                echo '</h3></div><br><br>
                                                <h2>' . substr(str_repeat(0, 2).$trajet['heure_arrive'], - 2) . ':' . substr(str_repeat(0, 2).$trajet['minute_arrive'], - 2) . '</h2>
                                                
                                            </div>
                                            
                                            <img src="../logo/down.png" alt="">
                                            
                                                
                                            
                                            <div class="trajet-ville">
                                                <div class="ville-quartier_1"><h2>' . $trajet['depart'] . '</h2><h3>' . $trajet['quartier_depart'] . '</h3></div><br><br>
                                                <div class="ville-quartier_2"><h2>' . $trajet['destination'] . '</h2><h3>' . $trajet['quartier_arrive'] . '</h3></div>
                                            </div>
                                        </div>
                                        <div class="prix">
                                            <h2>' . $trajet['prix'] . ' Fcfa</h2>
                                        </div>
                                    </div>
                                    <div class="trajet-statut">
                                        
                                        <div class="VIP">';
                                            if ($trajet['category'] == "VIP") {
                                                echo '<p><i class="fa-solid fa-crown"></i>' . $trajet['category'] . '</p>';
                                            }else{
                                                echo '<p>Classic</p>';
                                            } 
                                            $statement_2 = $db->prepare('SELECT * FROM car_options WHERE vehicule = ?');
                                            $statement_2->execute(array($trajet['vehicule']));
                                            echo '<div class="equipement">';
                                            while ($car_option = $statement_2->fetch()) {
                                                $statement_3 = $db->prepare('SELECT logo FROM equipements WHERE id = ?');
                                                $statement_3->execute(array($car_option['equipement']));
                                                while ($equipement = $statement_3->fetch()){
                                                    echo    '<img src="../logo/' . $equipement['logo'] . '" alt="">';
                                        
                                                }
                                            }
                                            echo '</div>
                                            </div>
                                    </div>
                                </div>
                            </a>';
                            
                }
                
                echo '</div>';
            }
            Database::disconnect();
        ?>

        
           
            
        
        
            <!-- tous les trajet avant 6h00 --->
            <div class="contenu" data-anim="4">
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>5:30</h2><br><br><br>
                                <h2>8:10</h2>
                                
                            </div>
                            
                            <img src="../logo/down.png" alt="">
                            
                                
                            
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
    
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>4:30</h2><br><br><br>
                                <h2>9:10</h2>
                            </div>
    
                            <img src="../logo/down.png" alt="">
    
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- tous les trajet 6h00->12h00 --->
            <div class="contenu" data-anim="5">
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>9:30</h2><br><br><br>
                                <h2>13:10</h2>
                                
                            </div>
                            
                            <img src="../logo/down.png" alt="">
                            
                                
                            
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
    
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>10:30</h2><br><br><br>
                                <h2>16:10</h2>
                            </div>
    
                            <img src="../logo/down.png" alt="">
    
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- tous les trajet 12h01->18h00 --->
            <div class="contenu" data-anim="6">
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>14:20</h2><br><br><br>
                                <h2>19:10</h2>
                                
                            </div>
                            
                            <img src="../logo/down.png" alt="">
                            
                                
                            
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
    
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>17:30</h2><br><br><br>
                                <h2>22:10</h2>
                            </div>
    
                            <img src="../logo/down.png" alt="">
    
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- tous les trajet 12h01->18h00 --->
            <div class="contenu" data-anim="7">
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>19:20</h2><br><br><br>
                                <h2>23:10</h2>
                                
                            </div>
                            
                            <img src="../logo/down.png" alt="">
                            
                                
                            
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
    
                <div class="post-container">
                    <div class="user-info">
                        <div class="user-trajet">
                            <div class="timelaps">
                                <h2>20:30</h2><br><br><br>
                                <h2>00:10</h2>
                            </div>
    
                            <img src="../logo/down.png" alt="">
    
                            <div class="trajet-ville">
                                <h2>Maroua</h2><br><br><br>
                                <h2>Douala</h2>
                            </div>
                        </div>
                        <div class="prix">
                            <h2>4000 Fcfa</h2>
                        </div>
                    </div>
                    <div class="trajet-statut">
                        
                        <div class="VIP">
                            <p>Classic</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    




    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="../js/suggestions.js"></script>
    <script src="../js/trajet.js"></script>

</body>

</html>