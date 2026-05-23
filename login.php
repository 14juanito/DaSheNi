<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $email = $_POST['email'];
  // $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = $_POST['pass'];
   //$pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
   $select_user->execute(array($email, $pass));
   

   if($row = $select_user->fetch(PDO::FETCH_ASSOC)){
      $_SESSION['user_id'] = $row['id'];
      header('location:menu.php');
   }else{
      $message[] = 'nom d\'utilisateur ou mot de passe incorrect !';
   }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Connexion - DaSheNi</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- section d'en-tête commence -->
<?php include 'components/user_header.php'; ?>
<!-- section d'en-tête se termine -->

<section class="form-container">

   <form action="#" method="post">
      <h3>Connexion</h3>
      <input type="email" name="email" required placeholder="Entrez votre email" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <div class="password-container">
         <input type="password" name="pass" required placeholder="Entrez votre mot de passe" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')" id="password">
         <i class="fa-solid fa-eye" id="togglePassword" style="cursor: pointer;"></i>
      </div>
      <input type="submit" value="Se connecter" name="submit" class="btn">
      <p>Vous n'avez pas de compte ? <a href="register.php">Inscrivez-vous ici</a></p>
   </form>

</section>

<?php include 'components/footer.php'; ?>

<!-- lien fichier js personnalisé -->
<script src="js/script.js"></script>
<script>
   const togglePassword = document.querySelector('#togglePassword');
   const password = document.querySelector('#password');

   togglePassword.addEventListener('click', function (e) {
      // toggle the type attribute
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      // toggle the eye slash icon
      this.classList.toggle('fa-eye-slash');
   });
</script>

</body>
</html>