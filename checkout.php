<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:index.php');
};

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $method = $_POST['method'];
   $method = filter_var($method, FILTER_SANITIZE_STRING);
   $address = $_POST['address'];
   $address = filter_var($address, FILTER_SANITIZE_STRING);
   $total_products = $_POST['total_products'];
   $total_price = $_POST['total_price'];

   $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
   $check_cart->execute([$user_id]);

   if($check_cart->rowCount() > 0){

      if($address == ''){
         $message[] = 'veuillez ajouter votre adresse !';
      }else{
         $order_code = 'DSN-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
         
         $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, order_code, name, number, email, method, address, total_products, total_price) VALUES(?,?,?,?,?,?,?,?,?)");
         $insert_order->execute([$user_id, $order_code, $name, $number, $email, $method, $address, $total_products, $total_price]);

         $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
         $delete_cart->execute([$user_id]);

         $message[] = 'commande passée avec succès ! Code: ' . $order_code;
      }
      
   }else{
      $message[] = 'votre panier est vide';
   }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Paiement - DaSheNi</title>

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
   <h3>Paiement</h3>
   <p><a href="index.php">accueil</a> <span> / paiement</span></p>
</div>

<section class="checkout">

   <h1 class="title">Résumé de la commande</h1>

<form action="" method="post">

   <div class="cart-items">
      <h3>Articles du panier</h3>
      <?php
         $grand_total = 0;
         $cart_items[] = '';
         $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
         $select_cart->execute([$user_id]);
         if($select_cart->rowCount() > 0){
            while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
               $cart_items[] = $fetch_cart['name'].' ('.$fetch_cart['price'].' x '. $fetch_cart['quantity'].') - ';
               $total_products = implode($cart_items);
               $grand_total += ($fetch_cart['price'] * $fetch_cart['quantity']);
      ?>
      <p><span class="name"><?= $fetch_cart['name']; ?></span><span class="price">$<?= $fetch_cart['price']; ?> x <?= $fetch_cart['quantity']; ?></span></p>
      <?php
            }
         }else{
            echo '<p class="empty">votre panier est vide !</p>';
         }
      ?>
      <p class="grand-total"><span class="name">total :</span><span class="price">$<?= $grand_total; ?></span></p>
      <a href="cart.php" class="btn">voir le panier</a>
   </div>

   <input type="hidden" name="total_products" value="<?= $total_products; ?>">
   <input type="hidden" name="total_price" value="<?= $grand_total; ?>" value="">
   <input type="hidden" name="name" value="<?= $fetch_profile['name'] ?>">
   <input type="hidden" name="number" value="<?= $fetch_profile['number'] ?>">
   <input type="hidden" name="email" value="<?= $fetch_profile['email'] ?>">
   <input type="hidden" name="address" value="<?= $fetch_profile['address'] ?>">

   <div class="user-info">
      <h3>vos informations</h3>
      <p><i class="fa-solid fa-user"></i><span><?= $fetch_profile['name'] ?></span></p>
      <p><i class="fa-solid fa-phone"></i><span><?= $fetch_profile['number'] ?></span></p>
      <p><i class="fa-solid fa-envelope"></i><span><?= $fetch_profile['email'] ?></span></p>
      <a href="update_profile.php" class="btn">mettre à jour les informations</a>
      <h3>adresse de livraison</h3>
      <p><i class="fa-solid fa-map-marker-alt"></i><span><?php if($fetch_profile['address'] == ''){echo 'veuillez entrer votre adresse';}else{echo $fetch_profile['address'];} ?></span></p>
      <a href="update_address.php" class="btn">mettre à jour l'adresse</a>
      <select name="method" class="box" required onchange="showWhatsApp(this.value)">
         <option value="" disabled selected>Sélectionnez le mode de paiement --</option>
         <option value="cash on delivery">Paiement à la livraison</option>
         <option value="Mobile Money (WhatsApp)">Mobile Money (WhatsApp)</option>
      </select>

      <div id="whatsapp-btn-container" style="display:none; margin: 1rem 0; border: var(--border); padding: 1.5rem; border-radius: .5rem; background: linear-gradient(135deg, #f0faf3 0%, #e8f5e9 100%);">
         <p style="font-size: 1.6rem; color: var(--black); margin-bottom: 1rem; font-weight: 600;"><i class="fa-brands fa-whatsapp" style="color:#25D366;"></i> Paiement Mobile Money via WhatsApp</p>
         <div class="flex-btn" style="flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
            <a href="https://wa.me/+243836768731?text=Bonjour%20DaSheNi%2C%20je%20souhaite%20effectuer%20un%20paiement%20M-Pesa%20pour%20ma%20commande." target="_blank" class="btn" style="background-color: #e21e26; color: white; flex: 1; min-width: 200px;">
               <i class="fa-brands fa-whatsapp"></i> Payer via M-Pesa
            </a>
            <a href="https://wa.me/+243836768731?text=Bonjour%20DaSheNi%2C%20je%20souhaite%20effectuer%20un%20paiement%20Orange%20Money%20pour%20ma%20commande." target="_blank" class="btn" style="background-color: #ff7900; color: white; flex: 1; min-width: 200px;">
               <i class="fa-brands fa-whatsapp"></i> Payer via Orange Money
            </a>
         </div>
         <div style="display:flex; align-items:center; gap:.6rem; background:#fff; border-radius:.5rem; padding:1rem 1.4rem; border: .1rem solid rgba(37,211,102,.3);">
            <i class="fa-solid fa-phone" style="color:#25D366;"></i>
            <span style="font-size:1.5rem; color:#333; font-weight:500;">Numéro Business : <strong>+243 836 768 731</strong></span>
         </div>
         <p style="font-size: 1.3rem; color: #666; margin-top: 1rem; font-style: italic;">Cliquez sur un bouton pour nous contacter directement sur WhatsApp et finaliser votre paiement.</p>
      </div>

      <input type="submit" value="passer la commande" class="btn <?php if($fetch_profile['address'] == ''){echo 'disabled';} ?>" style="width:100%; background:var(--chocolate); color:var(--white);" name="submit">
   </div>

</form>
   
</section>

<!-- section pied de page commence -->
<?php include 'components/footer.php'; ?>
<!-- section pied de page se termine -->

<!-- lien fichier js personnalisé -->
<script>
function showWhatsApp(val){
   const container = document.getElementById('whatsapp-btn-container');
   if(val === 'Mobile Money (WhatsApp)'){
      container.style.display = 'block';
   }else{
      container.style.display = 'none';
   }
}
</script>

<script src="js/script.js"></script>

</body>
</html>