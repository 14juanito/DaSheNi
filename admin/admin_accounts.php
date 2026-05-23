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
   $delete_admin = $conn->prepare("DELETE FROM `admin` WHERE id = ?");
   $delete_admin->execute([$delete_id]);
   header('location:admin_accounts.php');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Comptes admins</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- section comptes admins commence -->

<section class="accounts">

   <h1 class="heading">Comptes admins</h1>

   <div style="text-align: center; margin-bottom: 2rem;">
      <a href="register_admin.php" class="btn" style="width: auto; padding: 1rem 3rem;">Enregistrer un nouvel admin</a>
   </div>

   <div class="table-container">
      <table>
         <thead>
            <tr>
               <th>ID Admin</th>
               <th>Nom d'utilisateur</th>
               <th>Actions</th>
            </tr>
         </thead>
         <tbody>
         <?php
            $select_account = $conn->prepare("SELECT * FROM `admin`");
            $select_account->execute();
            if($select_account->rowCount() > 0){
               while($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)){  
         ?>
            <tr>
               <td><?= $fetch_accounts['id']; ?></td>
               <td><b><?= $fetch_accounts['name']; ?></b></td>
               <td>
                  <div class="flex-btn">
                     <a href="admin_accounts.php?delete=<?= $fetch_accounts['id']; ?>" class="delete-btn" onclick="return confirm('supprimer ce compte ?');">Supprimer</a>
                     <?php
                        if($fetch_accounts['id'] == $admin_id){
                           echo '<a href="update_profile.php" class="option-btn">Mettre à jour</a>';
                        }
                     ?>
                  </div>
               </td>
            </tr>
         <?php
               }
            }else{
               echo '<tr><td colspan="3" style="text-align:center;">aucun compte disponible</td></tr>';
            }
         ?>
         </tbody>
      </table>
   </div>

</section>

<!-- section comptes admins se termine -->

<!-- lien fichier js personnalisé -->
<script src="../js/admin_script.js"></script>

</body>
</html>