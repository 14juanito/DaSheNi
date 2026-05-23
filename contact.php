<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['send'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $msg = $_POST['msg'];
   $msg = filter_var($msg, FILTER_SANITIZE_STRING);

   $select_message = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
   $select_message->execute([$name, $email, $number, $msg]);

   if($select_message->rowCount() > 0){
      $message[] = 'Message déjà envoyé !';
   }else{

      $insert_message = $conn->prepare("INSERT INTO `messages`(user_id, name, email, number, message) VALUES(?,?,?,?,?)");
      $insert_message->execute([$user_id, $name, $email, $number, $msg]);

      $message[] = 'Message envoyé avec succès !';

   }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>contact</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body style="background-color: wheat;">
   
<!-- section d'en-tête commence -->
<?php include 'components/user_header.php'; ?>
<!-- section d'en-tête se termine -->

<div class="heading">
   <h3>Contactez-Nous</h3>
   <p><a href="index.php">Accueil</a> <span> / Contact</span></p>
</div>

<!-- section contact commence -->

<!-- Bouton WhatsApp rapide -->
<div style="text-align:center; padding: 1.5rem 2rem; background: linear-gradient(135deg, #f0faf3 0%, #e8f5e9 100%); border-bottom: .1rem solid rgba(0,0,0,.08);">
   <p style="font-size: 1.6rem; color: #333; margin-bottom: 1rem; font-weight: 500;">Vous préférez nous contacter directement ?</p>
   <a href="https://wa.me/+243836768731?text=Bonjour%20DaSheNi%2C%20je%20voudrais%20avoir%20plus%20d%27informations." target="_blank"
      style="display:inline-flex; align-items:center; gap:.8rem; background-color:#25D366; color:#fff; padding:1.2rem 2.8rem; border-radius:5rem; font-size:1.7rem; font-weight:bold; text-decoration:none; box-shadow: 0 4px 15px rgba(37,211,102,.35); transition: transform .2s, box-shadow .2s;"
      onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(37,211,102,.5)';"
      onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(37,211,102,.35)';">
      <i class="fa-brands fa-whatsapp" style="font-size:2.2rem;"></i>
      Contactez-nous sur WhatsApp
   </a>
   <p style="font-size:1.3rem; color:#777; margin-top:.8rem;">+243 836 768 731</p>
</div>

<section class="contact">

   <div class="row">

      <div class="image">
         <img src="images/contact-img.svg" alt="">
      </div>

      <form action="" method="post">
         <h3>Envoyez-nous votre message</h3>
         <input type="text" name="name" maxlength="50" class="box" placeholder="Entrez votre nom" required>
         <input type="number" name="number" min="0" max="9999999999" class="box" placeholder="Entrez votre numéro" required maxlength="10">
         <input type="email" name="email" maxlength="50" class="box" placeholder="Entrez votre email" required>
         <textarea name="msg" class="box" required placeholder="Entrez votre message" maxlength="500" cols="30" rows="10"></textarea>
         <!-- Bouton WhatsApp dans le formulaire -->
         <a href="https://wa.me/+243836768731?text=Bonjour%20DaSheNi%2C%20je%20voudrais%20avoir%20plus%20d%27informations." target="_blank"
            style="display:flex; align-items:center; justify-content:center; gap:.8rem; background-color:#25D366; color:#fff; padding:1.2rem 2rem; border-radius:.5rem; font-size:1.6rem; font-weight:bold; text-decoration:none; margin-bottom:1rem; box-shadow: 0 4px 12px rgba(37,211,102,.3);">
            <i class="fa-brands fa-whatsapp" style="font-size:2rem;"></i>
            WhatsApp — +243 836 768 731
         </a>
         <input type="submit" value="Envoyer" name="send" class="btn">
      </form>

   </div>

</section>

<!-- section contact se termine -->

<!-- section pied de page commence -->
<?php include 'components/footer.php'; ?>
<!-- section pied de page se termine -->

<!-- lien fichier js personnalisé -->
<script src="js/script.js"></script>

</body>
</html>