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
   $delete_message = $conn->prepare("DELETE FROM `messages` WHERE id = ?");
   $delete_message->execute([$delete_id]);
   header('location:messages.php');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>messages</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- section messages commence -->

<section class="messages">

   <h1 class="heading">messages</h1>

   <div class="table-container">
      <table>
         <thead>
            <tr>
               <th>Date & Heure</th>
               <th>Nom</th>
               <th>Email</th>
               <th>Numéro</th>
               <th>Message</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
         <?php
            $select_messages = $conn->prepare("SELECT * FROM `messages` ORDER BY send_at DESC");
            $select_messages->execute();
            if($select_messages->rowCount() > 0){
               while($fetch_messages = $select_messages->fetch(PDO::FETCH_ASSOC)){
         ?>
            <tr>
               <td><?= $fetch_messages['send_at']; ?></td>
               <td><b><?= $fetch_messages['name']; ?></b></td>
               <td><?= $fetch_messages['email']; ?></td>
               <td><?= $fetch_messages['number']; ?></td>
               <td><?= $fetch_messages['message']; ?></td>
               <td>
                  <a href="messages.php?delete=<?= $fetch_messages['id']; ?>" class="delete-btn" onclick="return confirm('supprimer ce message ?');">Supprimer</a>
               </td>
            </tr>
         <?php
               }
            }else{
               echo '<tr><td colspan="6" style="text-align:center;">vous n\'avez aucun message</td></tr>';
            }
         ?>
         </tbody>
      </table>
   </div>

</section>

<!-- section messages se termine -->

<!-- lien fichier js personnalisé -->
<script src="../js/admin_script.js"></script>

</body>
</html>