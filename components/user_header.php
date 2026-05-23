<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fa-solid fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <section class="flex">

      <a href="index.php" class="logo">DaSheNi</a>

      <?php
         $total_validated_orders = 0;
         if(!empty($user_id)){
            $count_validated_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? AND (payment_status = 'Complété' OR payment_status = 'completed')");
            $count_validated_orders->execute([$user_id]);
            $total_validated_orders = $count_validated_orders->rowCount();
         }
      ?>
      <nav class="navbar">
         <a href="index.php"><i class="fa-solid fa-home"></i> Accueil</a>
         <a href="menu.php"><i class="fa-solid fa-box-open"></i> Collection</a>
         <a href="orders.php"><i class="fa-solid fa-clipboard-list"></i> Commandes<?php if($total_validated_orders > 0){ echo ' <span style="background-color: #25D366; color: white; padding: .1rem .6rem; border-radius: 5rem; font-size: 1.2rem; font-weight: bold; margin-left: .5rem;"><i class="fa-solid fa-check"></i> '.$total_validated_orders.'</span>'; } ?></a>
         <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
      </nav>

      <div class="icons">
         <?php
            $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $count_cart_items->execute([$user_id]);
            $total_cart_items = $count_cart_items->rowCount();
         ?>
         <a href="search.php"><i class="fa-solid fa-search"></i></a>
         <a href="cart.php"><i class="fa-solid fa-shopping-cart"></i><span>(<?= $total_cart_items; ?>)</span></a>
         <div id="user-btn" class="fa-solid fa-user"></div>
         <div id="menu-btn" class="fa-solid fa-bars"></div>
      </div>

      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$user_id]);
            if($select_profile->rowCount() > 0){
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p class="name"><?= $fetch_profile['name']; ?></p>
         <div class="flex">
            <a href="profile.php" class="btn">profil</a>
            <a href="components/user_logout.php" onclick="return confirm('se déconnecter de ce site ?');" class="delete-btn">Déconnexion</a>
         </div>
         <p class="account">
            <a href="login.php">Connexion</a> ou
            <a href="register.php">Inscription</a>
         </p> 
         <?php
            }else{
         ?>
            <p class="name">Veuillez vous connecter d'abord !</p>
            <a href="login.php" class="btn">Connexion</a>
         <?php
          }
         ?>
      </div>

   </section>

</header>
