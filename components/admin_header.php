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

      <a href="dashboard.php" class="logo">Panneau<span>Admin</span></a>

      <?php
         $count_pending_orders = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = 'En attente' OR payment_status = 'pending'");
         $count_pending_orders->execute();
         $total_pending_orders = $count_pending_orders->rowCount();

         $count_messages = $conn->prepare("SELECT * FROM `messages`");
         $count_messages->execute();
         $total_messages = $count_messages->rowCount();
      ?>
      <nav class="navbar">
         <a href="dashboard.php"><i class="fa-solid fa-home"></i> <span>Accueil</span></a>
         <a href="products.php"><i class="fa-solid fa-box"></i> <span>Produits</span></a>
         <a href="placed_orders.php"><i class="fa-solid fa-shopping-cart"></i> <span>Commandes<?php if($total_pending_orders > 0){ echo ' <span style="background-color: #c0392b; color: white; padding: .2rem .6rem; border-radius: 5rem; font-size: 1.2rem; font-weight: bold; margin-left: .5rem;">'.$total_pending_orders.'</span>'; } ?></span></a>
         <a href="admin_accounts.php"><i class="fa-solid fa-user-shield"></i> <span>Admins</span></a>
         <a href="users_accounts.php"><i class="fa-solid fa-users"></i> <span>Utilisateurs</span></a>
         <a href="messages.php"><i class="fa-solid fa-envelope"></i> <span>Messages<?php if($total_messages > 0){ echo ' <span style="background-color: var(--gold); color: white; padding: .2rem .6rem; border-radius: 5rem; font-size: 1.2rem; font-weight: bold; margin-left: .5rem;">'.$total_messages.'</span>'; } ?></span></a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fa-solid fa-bars"></div>
         <div id="user-btn" class="fa-solid fa-user"></div>
      </div>

      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
            $select_profile->execute([$admin_id]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p><?= $fetch_profile['name']; ?></p>
         <a href="update_profile.php" class="btn">mettre à jour le profil</a>
         <div class="flex-btn">
            <a href="admin_login.php" class="option-btn">connexion</a>
            <a href="register_admin.php" class="option-btn">inscription</a>
         </div>
         <a href="../components/admin_logout.php" onclick="return confirm('se déconnecter de ce site ?');" class="delete-btn">déconnexion</a>
      </div>

   </section>

</header>