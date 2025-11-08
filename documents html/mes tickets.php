<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nomAgence</title>
    <link rel="stylesheet" href="../css/mes ticketsss.css">
    <script src="https://kit.fontawesome.com/cb3ea4ee00.js" crossorigin="anonymous"></script>


</head>

<body>
   
    <header>
        <div class="logo">
            <a href="index.html"> <span>Nom</span> Agence</a>
        </div>
        
        <div class="avatar">
            <img src="../images/egamozg_megamind-multfilmy-uolt_disnej_walt_disney-yumor-21556.jpeg" class="user-img"  alt="" onclick="toggleMenu()">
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
                <a href="mes tickets.html" class="sub-menu-link">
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
    </header>

    <main class="container">
        <div class="titre">
            <h1>Mes tickets</h1>
        </div>
        <!--<p id="descrip">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Veniam provident minus dicta, nostrum, aliquid possimus vitae beatae hic eveniet harum facere cum reiciendis odio optio saepe animi reprehenderit quis sunt!</p>--->
        <div class="ticket">
            <?php
                require '../admin/database.php';
                $db = Database::connect();
                $statement = $db->prepare('SELECT * FROM tickets WHERE client=?');
                $statement->execute(array($_COOKIE["id_client"]));
                $tickets = $statement->fetchAll();
                foreach($tickets as $ticket){
                    $recupData = $db->prepare('SELECT * FROM trajets WHERE id=?');
                    $recupData->execute(array($ticket['trajet']));
                    $trajet = $recupData->fetch();
                    echo '<div class="sous-ticket">
                            <div class="qr-ticket"><img src="lib/qrcodes/' . $ticket['image'] . '" alt=""></div>
                            <div>
                                <p>Date de voyage: ' . $trajet['date'] . '</p>
                                <p>Trajet: ' . $trajet['depart'] . '-' . $trajet['destination'] . '</p>
                                <p>Prix: ' . $trajet['prix'] . ' Fcfa</p>
                                <p>Statut: Classic</p>
                            </div>
                          </div>
                    ';
                }
            ?>
            <!--<div class="sous-ticket">
                <div style="padding: 15%;"><img src="lib/qrcodes/005_file_cb49691920eb99bf892990332db2af70.png" alt=""></div>
                <div>
                    <p>Date de voyage: 23/12/2022</p>
                    <p>Trajet: Douala-Yaounde</p>
                    <p>Prix: 3000 Fcfa</p>
                    <p>Statut: Classic</p>
                </div>
            </div>
            <div class="sous-ticket">
                <div style="padding: 15%;"><img src="../images/frame.png" alt=""></div>
                <div>
                    <p>Date de voyage: 24/12/2022</p>
                    <p>Trajet: Yaounde-Douala</p>
                    <p>Prix: 3000 Fcfa</p>
                    <p>Statut: Classic</p>
                </div>
            </div>  
            <div class="sous-ticket">
                <div style="padding: 15%;"><img src="../images/frame.png" alt=""></div>
                <div>
                    <p>Date de voyage: 24/12/2022</p>
                    <p>Trajet: Yaounde-Douala</p>
                    <p>Prix: 3000 Fcfa</p>
                    <p>Statut: Classic</p>
                </div>
            </div>  
            <div class="sous-ticket">
                <div style="padding: 15%;"><img src="../images/frame.png" alt=""></div>
                <div>
                    <p>Date de voyage: 24/12/2022</p>
                    <p>Trajet: Yaounde-Douala</p>
                    <p>Prix: 3000 Fcfa</p>
                    <p>Statut: Classic</p>
                </div>
            </div>  --->
            
        </div>
        <h4>Comment obtenir un billet numerique ?</h4>
        <div class="information">
            <div class="first">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="35" height="35" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m256 6c-138.071 0-250 111.929-250 250s111.929 250 250 250 250-111.929 250-250-111.929-250-250-250zm52.075 374.689h-67.182v-192.865h-36.968v-56.513h104.15z" fill="#000000" data-original="#000000" class=""></path></g></svg>
                <h6>Etape 1</h6>
                <p>Selectionner un itinéraire de voyage et valider la commande</p>
            </div>
            <div class="second">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="35" height="35" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m256 6c-138.071 0-250 111.929-250 250s111.929 250 250 250 250-111.929 250-250-111.929-250-250-250zm92.738 377.871h-185.476v-15.18c100.338-118.344 114.158-137.469 114.158-158.879 0-13.522-8.909-22.59-21.682-22.59-14 0-22.535 9.442-22.535 24.454v4.824h-65.922v-4.613c0-50.423 33.05-83.753 87.651-83.753 52.9 0 89.423 32.524 89.423 79.343 0 31.381-11.61 55.471-64.947 117.254h69.33z" fill="#000000" data-original="#000000" class=""></path></g></svg>
                <h6>Etape 2</h6>
                <p>Remplir des informations personnelle et valider le payement</p>
            </div>
            <div class="third">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="35" height="35" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m256 6c-138.071 0-250 111.929-250 250s111.929 250 250 250 250-111.929 250-250-111.929-250-250-250zm-1.045 377.577c-53.591 0-90.432-34.981-91.931-86.6h64.009c.749 17.58 11.682 29.262 28.081 29.262 17.046 0 29-12.548 29-30.773s-12.388-29.536-31.795-29.536h-39.945v-13.9l40.608-66.763h-83.7v-56.844h171.118v11.457l-50.052 80.127c35.754 8.97 58.628 37.913 58.628 76.535 0 50.716-39.304 87.035-94.021 87.035z" fill="#000000" data-original="#000000" class=""></path></g></svg>
                <h6>Etape 3</h6>
                <p>Recevoir son billet numerique par email ou/et l'enregistrer sur appereil</p>
            </div>
            <div class="fourth">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="35" height="35" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m256 6c-138.071 0-250 111.929-250 250s111.929 250 250 250 250-111.929 250-250-111.929-250-250-250zm80.631 329.883v44.806h-64.081v-44.806h-119.716v-12.2l79.887-192.376h66.23l-61.767 148.7h39.885l14.631-54.923h44.933v54.924h22.534v55.875z" fill="#000000" data-original="#000000" class=""></path></g></svg>
                <h6>Etape 4</h6>
                <p>Presenter son billet numerique à l'embarquement du bus</p>
            </div>
        </div>
    </main>
    <footer>
        <p>Réalisé par <span>Nom Société</span> | tous les droits réservés.</p>
    </footer>
        
    
   
    <script src="../js/script.js"></script>
</body>

</html>