<?php

include '../components/connect.php';

session_start();

if(isset($_SESSION["admin_id"])){ $admin_id = $_SESSION["admin_id"]; }else{ $admin_id = ""; }

if(empty($admin_id)){
   header("location:admin_login.php");
   exit();
}

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);

   if(!empty($name)){
      $select_name = $conn->prepare("SELECT * FROM `admin` WHERE name = ?");
      $select_name->execute([$name]);
      if($select_name->rowCount() > 0){
         $message[] = 'Nom d\'utilisateur déjà pris !';
      }else{
         $update_name = $conn->prepare("UPDATE `admin` SET name = ? WHERE id = ?");
         $update_name->execute([$name, $admin_id]);
      }
   }

   $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
   $select_old_pass = $conn->prepare("SELECT password FROM `admin` WHERE id = ?");
   $select_old_pass->execute([$admin_id]);
   $fetch_prev_pass = $select_old_pass->fetch(PDO::FETCH_ASSOC);
   $prev_pass = $fetch_prev_pass['password'];
   $old_pass = sha1($_POST['old_pass']);
   $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);
   $new_pass = sha1($_POST['new_pass']);
   $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
   $confirm_pass = sha1($_POST['confirm_pass']);
   $confirm_pass = filter_var($confirm_pass, FILTER_SANITIZE_STRING);

   if($old_pass != $empty_pass){
      if($old_pass != $prev_pass){
         $message[] = 'Ancien mot de passe incorrect !';
      }elseif($new_pass != $confirm_pass){
         $message[] = 'Le mot de passe de confirmation ne correspond pas !';
      }else{
         if($new_pass != $empty_pass){
            $update_pass = $conn->prepare("UPDATE `admin` SET password = ? WHERE id = ?");
            $update_pass->execute([$confirm_pass, $admin_id]);
            $message[] = 'Mot de passe mis à jour avec succès !';
         }else{
            $message[] = 'Veuillez entrer un nouveau mot de passe !';
         }
      }
   }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Mise à jour du profil</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- section mise à jour du profil admin commence -->

<section class="form-container">

   <div class="table-container" style="max-width: 50rem; margin: 2rem auto;">
      <form action="" method="POST" style="padding: 2rem;">
         <h3 style="text-align: center; font-size: 2.2rem; color: var(--chocolate); margin-bottom: 2rem;">Mettre à jour le profil</h3>
         
         <span style="font-size: 1.5rem; color: var(--gold); font-weight: bold;">Nom d'utilisateur</span>
         <input type="text" name="name" maxlength="20" class="box" oninput="this.value = this.value.replace(/\s/g, '')" placeholder="<?= $fetch_profile['name']; ?>" style="width: 100%; margin: 1rem 0;">
         
         <span style="font-size: 1.5rem; color: var(--gold); font-weight: bold;">Ancien mot de passe</span>
         <input type="password" name="old_pass" maxlength="20" placeholder="entrez votre ancien mot de passe" class="box" oninput="this.value = this.value.replace(/\s/g, '')" style="width: 100%; margin: 1rem 0;">
         
         <span style="font-size: 1.5rem; color: var(--gold); font-weight: bold;">Nouveau mot de passe</span>
         <input type="password" name="new_pass" maxlength="20" placeholder="entrez votre nouveau mot de passe" class="box" oninput="this.value = this.value.replace(/\s/g, '')" style="width: 100%; margin: 1rem 0;">
         
         <span style="font-size: 1.5rem; color: var(--gold); font-weight: bold;">Confirmer le mot de passe</span>
         <input type="password" name="confirm_pass" maxlength="20" placeholder="confirmez votre nouveau mot de passe" class="box" oninput="this.value = this.value.replace(/\s/g, '')" style="width: 100%; margin: 1rem 0;">
         
         <input type="submit" value="Mettre à jour maintenant" name="submit" class="btn" style="width: 100%; margin-top: 1rem;">
      </form>
   </div>

</section>

<!-- section mise à jour du profil admin se termine -->

<!-- lien fichier js personnalisé -->
<script src="../js/admin_script.js"></script>

</body>
</html>