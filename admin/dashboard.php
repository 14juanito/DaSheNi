<?php

include '../components/connect.php';

session_start();

if(isset($_SESSION['admin_id'])){
   if(isset($_SESSION["admin_id"])){ $admin_id = $_SESSION["admin_id"]; }else{ $admin_id = ""; }
}else{
   $admin_id = '';
}

if(empty($admin_id)){
   header('location:admin_login.php');
   exit();
}
 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Tableau de bord</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- section tableau de bord admin commence -->

<section class="dashboard">

   <h1 class="heading">Tableau de bord</h1>

   <div class="box-container">

   <div class="box">
      <i class="fa-solid fa-smile-beam" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3>Bienvenue !</h3>
      <p><?= $fetch_profile['name']; ?></p>
      <a href="update_profile.php" class="btn">Mettre à jour le profil</a>
   </div>

   <div class="box">
      <?php
         $total_pendings = 0;
         $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
         $select_pendings->execute(['En attente']);
         while($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)){
            $total_pendings += $fetch_pendings['total_price'];
         }
      ?>
      <i class="fa-solid fa-hourglass-half" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3><span>$</span><?= $total_pendings; ?><span></span></h3>
      <p>Total en attente</p>
      <a href="placed_orders.php" class="btn">Voir les commandes</a>
   </div>

   <div class="box">
      <?php
         $total_completes = 0;
         $select_completes = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
         $select_completes->execute(['Complété']);
         while($fetch_completes = $select_completes->fetch(PDO::FETCH_ASSOC)){
            $total_completes += $fetch_completes['total_price'];
         }
      ?>
      <i class="fa-solid fa-check-double" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3><span>$</span><?= $total_completes; ?><span></span></h3>
      <p>Total complété</p>
      <a href="placed_orders.php" class="btn">Voir les commandes</a>
   </div>

   <div class="box">
      <?php
         $select_orders = $conn->prepare("SELECT * FROM `orders`");
         $select_orders->execute();
         $numbers_of_orders = $select_orders->rowCount();
      ?>
      <i class="fa-solid fa-shopping-basket" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3><?= $numbers_of_orders; ?></h3>
      <p>Total des commandes</p>
      <a href="placed_orders.php" class="btn">Voir les commandes</a>
   </div>

   <div class="box">
      <?php
         $select_products = $conn->prepare("SELECT * FROM `products`");
         $select_products->execute();
         $numbers_of_products = $select_products->rowCount();
      ?>
      <i class="fa-solid fa-spray-can" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3><?= $numbers_of_products; ?></h3>
      <p>Produits ajoutés</p>
      <a href="products.php" class="btn">Voir les produits</a>
   </div>

   <div class="box">
      <?php
         $select_users = $conn->prepare("SELECT * FROM `users`");
         $select_users->execute();
         $numbers_of_users = $select_users->rowCount();
      ?>
      <i class="fa-solid fa-users" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3><?= $numbers_of_users; ?></h3>
      <p>Comptes utilisateurs</p>
      <a href="users_accounts.php" class="btn">Voir les utilisateurs</a>
   </div>

   <div class="box">
      <?php
         $select_admins = $conn->prepare("SELECT * FROM `admin`");
         $select_admins->execute();
         $numbers_of_admins = $select_admins->rowCount();
      ?>
      <i class="fa-solid fa-user-shield" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3><?= $numbers_of_admins; ?></h3>
      <p>Admins</p>
      <a href="admin_accounts.php" class="btn">Voir les admins</a>
   </div>

   <div class="box">
      <?php
         $select_messages = $conn->prepare("SELECT * FROM `messages`");
         $select_messages->execute();
         $numbers_of_messages = $select_messages->rowCount();
      ?>
      <i class="fa-solid fa-envelope-open-text" style="font-size: 3rem; color: var(--gold); margin-bottom: 1rem;"></i>
      <h3><?= $numbers_of_messages; ?></h3>
      <p>Nouveaux messages</p>
      <a href="messages.php" class="btn">Voir les messages</a>
   </div>

   </div>

</section>

<!-- section tableau de bord admin se termine -->

<!-- lien fichier js personnalisé -->
<script src="../js/admin_script.js"></script>

</body>
</html>