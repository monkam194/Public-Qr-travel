<?php
  require '../admin/database.php';
  $espace = $passwordError_in = $emailError_in = $passwordError_up = $passwordError_up_2 = $emailError_up = $nomError = "";
  
   

  if(!empty($_POST)){
    $slide = checkInput($_POST['slide']);
    if ($slide == "login") {
      $isSuccess = true;
      $email = checkInput($_POST['email_in']);
      $password = checkInput($_POST['password_in']);
      $db = Database::connect();
      $statement = $db->query("SELECT * FROM clients WHERE email='$email' && password='$password' ");
      $clients = $statement->fetch();
      if (empty($email)) {
        $isSuccess = false;
        $emailError_in="<p>Veuillez entré votre email !</p>";
        $espace = "<br>";
      }
      if (empty($password)) {
        $isSuccess = false;
        $passwordError_in="<p>Veuillez entré votre mot de passe !</p>";
        $espace = "<br>";
      }
      if (empty($clients)) {
        $isSuccess = false;
        $emailError_in="<p>Mot de passe ou email incorect !</p>";
        $espace = "<br>";
      }
      if ($isSuccess) {
        setcookie("nom", $clients['nom'] , time() + 4200);
        setcookie("type_client", $clients['type_client'] , time() + 4200);
        setcookie("id_client", $clients['id'] , time() + 4200);
        header('location: index.php');
      }
    }
    if ($slide == "signup") {
      $isSuccess = true;
      $nom = checkInput($_POST['nom']);
      $email = checkInput($_POST['email_up']);
      $password = checkInput($_POST['password_up']);
      $password_2 = checkInput($_POST['password_up_2']);
      $db = Database::connect();
      $statement = $db->query("SELECT * FROM clients WHERE email='$email' ");
      $clients = $statement->fetch();
      if (empty($nom)) {
        $isSuccess = false;
        $nomError="<p>Veuillez entré votre nom !</p>";
      }
      if(!isEmail($email)){
        $emailError_up = "<p>Désolé mais cet email n'est pas correct</p>";
        $isSuccess = false;
      }
      if (empty($email)) {
        $isSuccess = false;
        $emailError_up="<p>Veuillez entré votre email !</p>";
      }
      if (empty($password)) {
        $isSuccess = false;
        $passwordError_up="<p>Veuillez entré votre mot de passe !</p>";
      }
      if (empty($password_2)) {
        $isSuccess = false;
        $passwordError_up_2="<p>Veuillez confirmé votre mot de passe !</p>";
      }
      if (!empty($clients)) {
        $isSuccess = false;
        $nomError="<p>Cet utilisateur est déjà enregistré :)</p>";
      }
      if ($password != $password_2) {
        $isSuccess = false;
        $passwordError_up_2="<p>Le mot de passe n'est pas identique !</p>";
      }
      if ($isSuccess) {
        $statement_2 = $db->prepare("INSERT INTO clients (nom,email,password) values(?,?,?) ");
        $statement_2->execute(array($nom,$email,$password));
        setcookie("nom", $nom , time() + 4200);
        setcookie("type_client", "user" , time() + 4200);
        setcookie("id_client", $clients['id'] , time() + 4200);
        header('location: index.php');
      }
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
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>QR-travel</title>
    <link rel="stylesheet" href="../css/formulairexxx.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  </head>
  <body>
    <header>
      
      <div class="logo">
        <img class="mylogo" src="../logo/1-removebg-preview.png" alt="">
      </div>
      
    </header>
    <form action="formulaire.php" method="post">
      <div class="wrapper">
        <div class="title-text">
          <div class="title login">Connectez vous</div>
          <div class="title signup">Enregistrement</div>
        </div>
        <div class="form-container">
          <div class="slide-controls">
            <input type="radio" value="login" name="slide" id="login" checked>
            <input type="radio" value="signup" name="slide" id="signup">
            <label for="login" class="slide login">Connexion</label>
            <label for="signup" class="slide signup">Enregistrement</label>
            <div class="slider-tab"></div>
          </div>
          
          <div class="form-inner">
            <div class="login form" method="post">
              <br>
              <div class="field">
                <input type="text" placeholder="Adresse email" name="email_in" >
                <?php echo $emailError_in; ?>
              </div>
              <div class="field">
                <input type="password" placeholder="Mot de passe" name="password_in">
                <?php echo $passwordError_in; ?>
              </div>
              <?php echo $espace; ?>
              <div class="pass-link"><a href="#">Mot de passe oublié?</a></div>
              <div class="field btn">
                <div class="btn-layer"></div>
                <input type="submit" value="Valider">
              </div>
              <div class="signup-link">Pas de compte? <a href="">Enregistrez vous</a></div>
            </div>
            <div action="formulaire.php" class="signup form">
              <div class="field">
                <input type="text" placeholder="Nom" name="nom" >
                <?php echo $nomError; ?>
              </div>
              
              <div class="field">
                <input type="text" placeholder="Adresse email" name="email_up">
                <?php echo $emailError_up; ?>
              </div>
              <div class="field">
                <input type="password" placeholder="Mot de passe" name="password_up">
                <?php echo $passwordError_up; ?>
              </div>
              <div class="field">
                <input type="password" placeholder="Confirme Mot de passe" name="password_up_2">
                <?php echo $passwordError_up_2; ?>
              </div>
              <div class="field btn">
                <div class="btn-layer"></div>
                <input type="submit" value="Valider">
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
    

    <script>
      const loginText = document.querySelector(".title-text .login");
      const loginForm = document.querySelector(".form.login");
      const loginBtn = document.querySelector("label.login");
      const signupBtn = document.querySelector("label.signup");
      const signupLink = document.querySelector(".form .signup-link a");
      signupBtn.onclick = (()=>{
        loginForm.style.marginLeft = "-50%";
        loginText.style.marginLeft = "-50%";
      });
      loginBtn.onclick = (()=>{
        loginForm.style.marginLeft = "0%";
        loginText.style.marginLeft = "0%";
      });
      signupLink.onclick = (()=>{
        signupBtn.click();
        return false;
      });
    </script>

  </body>
</html>
