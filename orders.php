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
   <title>Mes Commandes - DaSheNi</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- section d'en-tête commence -->
<?php include 'components/user_header.php'; ?>
<!-- section d'en-tête se termine -->

<div class="heading">
   <h3>Mes Commandes</h3>
   <p><a href="index.php">Accueil</a> <span> / Commandes</span></p>
</div>

<section class="orders">

   <h1 class="title">Vos Commandes</h1>

   <!-- Barre de recherche -->
   <div style="max-width: 600px; margin: 0 auto 3rem auto; padding: 0 2rem;">
      <form action="" method="GET" style="display: flex; gap: 1rem; background: #fff; padding: .8rem; border-radius: .5rem; border: var(--border); box-shadow: var(--box-shadow);">
         <input type="text" name="search" placeholder="Rechercher une commande par code, nom, produit..." value="<?php if(isset($_GET['search'])){ echo htmlspecialchars($_GET['search']); } ?>" style="flex: 1; border: none; outline: none; padding: 1rem; font-size: 1.6rem;">
         <button type="submit" style="background: var(--chocolate); color: white; border: none; padding: 1rem 2rem; border-radius: .5rem; font-size: 1.5rem; font-weight: bold; cursor: pointer; transition: background .2s;" onmouseover="this.style.background='var(--gold)';" onmouseout="this.style.background='var(--chocolate)';">
            <i class="fa-solid fa-search"></i>
         </button>
      </form>
   </div>

   <div class="box-container">

   <?php
      if($user_id == ''){
         echo '<p class="empty">veuillez vous connecter pour voir vos commandes</p>';
      }else{
         if(isset($_GET['search']) && !empty($_GET['search'])){
            $search = "%" . $_GET['search'] . "%";
            $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? AND (order_code LIKE ? OR name LIKE ? OR total_products LIKE ? OR method LIKE ? OR payment_status LIKE ?) ORDER BY placed_on DESC");
            $select_orders->execute([$user_id, $search, $search, $search, $search, $search]);
         }else{
            $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY placed_on DESC");
            $select_orders->execute([$user_id]);
         }
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <p>Code commande : <span style="color:var(--gold); font-weight:bold;"><?= $fetch_orders['order_code']; ?></span></p>
      <p>passé le : <span><?= $fetch_orders['placed_on']; ?></span></p>
      <p>nom : <span><?= $fetch_orders['name']; ?></span></p>
      <p>email : <span><?= $fetch_orders['email']; ?></span></p>
      <p>numéro : <span><?= $fetch_orders['number']; ?></span></p>
      <p>adresse : <span><?= $fetch_orders['address']; ?></span></p>
      <p>méthode de paiement : <span><?= $fetch_orders['method']; ?></span></p>
      <p>vos commandes : <span><?= $fetch_orders['total_products']; ?></span></p>
      <p>prix total : <span>$<?= $fetch_orders['total_price']; ?>/-</span></p>
      <p>statut de paiement : <span style="color:<?php if($fetch_orders['payment_status'] == 'en attente'){ echo 'red'; }else{ echo 'green'; }; ?>"><?= $fetch_orders['payment_status']; ?></span> </p>
      <a href="view_receipt.php?get_id=<?= $fetch_orders['id']; ?>" class="btn" style="background-color: var(--gold); margin-top: 1rem;">Voir le reçu</a>
   </div>
   <?php
      }
      }else{
         echo '<p class="empty">aucune commande passée pour le moment !</p>';
      }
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