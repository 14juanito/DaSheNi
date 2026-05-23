<?php

include '../components/connect.php';

session_start();

if(isset($_SESSION["admin_id"])){ $admin_id = $_SESSION["admin_id"]; }else{ $admin_id = ""; }

if(empty($admin_id)){
   header("location:admin_login.php");
   exit();
}

if(isset($_POST['update_payment'])){

   $order_id = $_POST['order_id'];
   $payment_status = $_POST['payment_status'];
   $update_status = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
   $update_status->execute([$payment_status, $order_id]);
   $message[] = 'Statut de paiement mis à jour !';

}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
   $delete_order->execute([$delete_id]);
   header('location:placed_orders.php');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Commandes passées</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- section commandes passées commence -->

<section class="placed-orders">

   <h1 class="heading">commandes passées</h1>

   <!-- Barre de recherche Admin -->
   <div style="max-width: 600px; margin: 0 auto 3rem auto; padding: 0 2rem;">
      <form action="" method="GET" style="display: flex; gap: 1rem; background: #fff; padding: .8rem; border-radius: .5rem; border: var(--border); box-shadow: 0 4px 10px rgba(0,0,0,.05);">
         <input type="text" name="search" placeholder="Rechercher par code, nom, contact, produit..." value="<?php if(isset($_GET['search'])){ echo htmlspecialchars($_GET['search']); } ?>" style="flex: 1; border: none; outline: none; padding: 1rem; font-size: 1.6rem; background: transparent;">
         <button type="submit" style="background: var(--chocolate); color: white; border: none; padding: 1rem 2.5rem; border-radius: .5rem; font-size: 1.5rem; font-weight: bold; cursor: pointer; transition: background .2s;" onmouseover="this.style.background='var(--gold)';" onmouseout="this.style.background='var(--chocolate)';">
            <i class="fa-solid fa-search"></i> Rechercher
         </button>
      </form>
   </div>

   <div class="table-container">
      <table>
         <thead>
            <tr>
               <th>Code Commande</th>
               <th>Date & Heure</th>
               <th>Client</th>
               <th>Contact</th>
               <th>Adresse</th>
               <th>Produits</th>
               <th>Total</th>
               <th>Paiement</th>
               <th>Statut</th>
               <th>Actions</th>
            </tr>
         </thead>
         <tbody>
         <?php
            if(isset($_GET['search']) && !empty($_GET['search'])){
               $search = "%" . $_GET['search'] . "%";
               $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE order_code LIKE ? OR name LIKE ? OR number LIKE ? OR email LIKE ? OR address LIKE ? OR total_products LIKE ? OR method LIKE ? OR payment_status LIKE ? ORDER BY placed_on DESC");
               $select_orders->execute([$search, $search, $search, $search, $search, $search, $search, $search]);
            }else{
               $select_orders = $conn->prepare("SELECT * FROM `orders` ORDER BY placed_on DESC");
               $select_orders->execute();
            }
            if($select_orders->rowCount() > 0){
               while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
         ?>
            <tr>
               <td><b><?= $fetch_orders['order_code']; ?></b></td>
               <td><?= $fetch_orders['placed_on']; ?></td>
               <td>
                  ID: <?= $fetch_orders['user_id']; ?><br>
                  <b><?= $fetch_orders['name']; ?></b>
               </td>
               <td>
                  <?= $fetch_orders['email']; ?><br>
                  <?= $fetch_orders['number']; ?>
               </td>
               <td><?= $fetch_orders['address']; ?></td>
               <td><?= $fetch_orders['total_products']; ?></td>
               <td><b>$<?= $fetch_orders['total_price']; ?></b></td>
               <td><?= $fetch_orders['method']; ?></td>
               <td>
                  <form action="" method="POST">
                     <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
                     <select name="payment_status" class="drop-down" style="padding: .5rem; border: var(--border); border-radius: .5rem;">
                        <option value="" selected disabled><?= $fetch_orders['payment_status']; ?></option>
                        <option value="En attente">En attente</option>
                        <option value="Complété">Complété</option>
                     </select>
               </td>
               <td>
                     <div class="flex-btn" style="flex-direction: column; gap: .5rem;">
                        <input type="submit" value="Mettre à jour" class="btn" name="update_payment">
                        <a href="placed_orders.php?delete=<?= $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('supprimer cette commande ?');">Supprimer</a>
                     </div>
                  </form>
               </td>
            </tr>
         <?php
               }
            }else{
               echo '<tr><td colspan="9" style="text-align:center;">aucune commande passée pour le moment !</td></tr>';
            }
         ?>
         </tbody>
      </table>
   </div>

</section>

<!-- section commandes passées se termine -->

<!-- lien fichier js personnalisé -->
<script src="../js/admin_script.js"></script>

</body>
</html>