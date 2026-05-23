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

   $address = $_POST['building'].', '.$_POST['area'].', '.$_POST['town'] .', '. $_POST['city'];
   $address = filter_var($address, FILTER_SANITIZE_STRING);

   $update_address = $conn->prepare("UPDATE `users` set address = ? WHERE id = ?");
   $update_address->execute([$address, $user_id]);

   $message[] = 'adresse enregistrée !';

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>mettre à jour l'adresse</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body style="background-color: wheat;">
   
<?php include 'components/user_header.php' ?>

<section class="form-container">

   <form action="" method="post">
      <h3>votre adresse</h3>
      <input type="text" class="box" placeholder="Numéro de bâtiment" required maxlength="50" name="building">
      <input type="text" class="box" placeholder="Nom du quartier" required maxlength="50" name="area">
      <input type="text" class="box" placeholder="Nom de l'avenue" required maxlength="50" name="town">
      <input type="text" class="box" placeholder="Nom de la commune" required maxlength="50" name="city">
      <input type="submit" value="enregistrer l'adresse" name="submit" class="btn">
   </form>

</section>

<?php include 'components/footer.php' ?>

<!-- lien fichier js personnalisé -->
<script src="js/script.js"></script>

</body>
</html>