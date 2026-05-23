<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Mon Profil - DaSheNi</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- section d'en-tête commence -->
<?php include 'components/user_header.php'; ?>
<!-- section d'en-tête se termine -->

<section class="user-details">
   <div class="user">
      <?php
         $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
         $select_profile->execute([$user_id]);
         if($select_profile->rowCount() > 0){
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
      ?>
      <img src="images/user-icon.png" alt="">
      <p><i class="fa-solid fa-user"></i> <span><?= $fetch_profile['name']; ?></span></p>
      <p><i class="fa-solid fa-phone"></i> <span><?= $fetch_profile['number']; ?></span></p>
      <p><i class="fa-solid fa-envelope"></i> <span><?= $fetch_profile['email']; ?></span></p>
      <a href="update_profile.php" class="btn">Mettre à jour le profil</a>
      
      <div style="margin: 2rem 0; padding: 1.5rem; background-color: #f5f5f5; border-radius: .5rem; border: var(--border);">
         <p style="margin-bottom: 1rem; color: var(--gold); font-weight: bold;"><i class="fa-solid fa-map-marker-alt"></i> Adresse de livraison</p>
         <span style="font-size: 1.6rem; color: var(--black);"><?php if($fetch_profile['address'] == ''){echo 'veuillez entrer votre adresse';}else{echo $fetch_profile['address'];} ?></span>
      </div>
      
      <a href="update_address.php" class="option-btn">Mettre à jour l'adresse</a>
      <?php
         }else{
      ?>
      <p class="empty">Aucune information disponible!</p>
      <?php
         }
      ?>
   </div>
</section>

<!-- section pied de page commence -->
<?php include 'components/footer.php'; ?>
<!-- section pied de page se termine -->

<!-- lien fichier js personnalisé -->
<script src="js/script.js"></script>

</body>
</html>