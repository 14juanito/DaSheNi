<?php

include '../components/connect.php';

session_start();

if(isset($_SESSION["admin_id"])){ $admin_id = $_SESSION["admin_id"]; }else{ $admin_id = ""; }

if(empty($admin_id)){
   header("location:admin_login.php");
   exit();
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_users = $conn->prepare("DELETE FROM `users` WHERE id = ?");
   $delete_users->execute([$delete_id]);
   $delete_order = $conn->prepare("DELETE FROM `orders` WHERE user_id = ?");
   $delete_order->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
   $delete_cart->execute([$delete_id]);
   header('location:users_accounts.php');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>comptes utilisateurs</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- section comptes utilisateurs commence -->

<section class="accounts">

   <h1 class="heading">comptes utilisateurs</h1>

   <div class="table-container">
      <table>
         <thead>
            <tr>
               <th>ID Utilisateur</th>
               <th>Nom d'utilisateur</th>
               <th>Email</th>
               <th>Numéro</th>
               <th>Date d'inscription</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
         <?php
            $select_account = $conn->prepare("SELECT * FROM `users` ORDER BY created_at DESC");
            $select_account->execute();
            if($select_account->rowCount() > 0){
               while($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)){  
         ?>
            <tr>
               <td><?= $fetch_accounts['id']; ?></td>
               <td><b><?= $fetch_accounts['name']; ?></b></td>
               <td><?= $fetch_accounts['email']; ?></td>
               <td><?= $fetch_accounts['number']; ?></td>
               <td><?= $fetch_accounts['created_at']; ?></td>
               <td>
                  <a href="users_accounts.php?delete=<?= $fetch_accounts['id']; ?>" class="delete-btn" onclick="return confirm('supprimer ce compte ?');">Supprimer</a>
               </td>
            </tr>
         <?php
               }
            }else{
               echo '<tr><td colspan="6" style="text-align:center;">aucun compte disponible</td></tr>';
            }
         ?>
         </tbody>
      </table>
   </div>

</section>

<!-- section comptes utilisateurs se termine -->

<!-- lien fichier js personnalisé -->
<script src="../js/admin_script.js"></script>

</body>
</html>