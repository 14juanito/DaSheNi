<?php

include '../components/connect.php';

session_start();

if(isset($_SESSION["admin_id"])){ $admin_id = $_SESSION["admin_id"]; }else{ $admin_id = ""; }

if(empty($admin_id)){
   header("location:admin_login.php");
   exit();
}

if(isset($_POST['update'])){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $category = $_POST['category'];
   $category = filter_var($category, FILTER_SANITIZE_STRING);

   $update_product = $conn->prepare("UPDATE `products` SET name = ?, category = ?, price = ? WHERE id = ?");
   $update_product->execute([$name, $category, $price, $pid]);

   $message[] = 'produit mis à jour !';

   $old_image = $_POST['old_image'];
   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = '../uploaded_img/'.$image;

   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'la taille de l\'image est trop grande !';
      }else{
         $update_image = $conn->prepare("UPDATE `products` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $pid]);
         move_uploaded_file($image_tmp_name, $image_folder);
         unlink('../uploaded_img/'.$old_image);
         $message[] = 'image mise à jour !';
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
   <title>Mettre à jour le produit</title>

   <!-- lien cdn font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- lien fichier css personnalisé -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- section de mise à jour du produit commence -->

<section class="update-product">

   <h1 class="heading">Mettre à jour le produit</h1>

   <?php
      $update_id = $_GET['update'];
      $show_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
      $show_products->execute([$update_id]);
      if($show_products->rowCount() > 0){
         while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){  
   ?>
   <div class="table-container" style="max-width: 70rem; margin: 2rem auto;">
      <form action="" method="POST" enctype="multipart/form-data" style="padding: 2rem;">
         <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
         <input type="hidden" name="old_image" value="<?= $fetch_products['image']; ?>">
         
         <div style="text-align: center; margin-bottom: 2rem;">
            <img src="../uploaded_img/<?= $fetch_products['image']; ?>" alt="" style="height: 20rem; border-radius: .5rem; border: var(--border);">
         </div>

         <span style="font-size: 1.6rem; color: var(--chocolate); font-weight: bold;">Mettre à jour le nom</span>
         <input type="text" required placeholder="entrez le nom du produit" name="name" maxlength="100" class="box" value="<?= $fetch_products['name']; ?>" style="width: 100%; margin: 1rem 0;">
         
         <span style="font-size: 1.6rem; color: var(--chocolate); font-weight: bold;">Mettre à jour le prix</span>
         <input type="number" min="0" max="9999999999" required placeholder="entrez le prix du produit" name="price" onkeypress="if(this.value.length == 10) return false;" class="box" value="<?= $fetch_products['price']; ?>" style="width: 100%; margin: 1rem 0;">
         
         <span style="font-size: 1.6rem; color: var(--chocolate); font-weight: bold;">Mettre à jour la catégorie</span>
         <select name="category" class="box" required style="width: 100%; margin: 1rem 0;">
            <?php
               $load_cats = $conn->prepare("SELECT * FROM `categories` ORDER BY name ASC");
               $load_cats->execute();
               $cats_exist = false;
               while($row_cat = $load_cats->fetch(PDO::FETCH_ASSOC)){
                  $cats_exist = true;
                  $selected = ($row_cat['name'] == $fetch_products['category']) ? 'selected' : '';
                  echo '<option value="'.htmlspecialchars($row_cat['name']).'" '.$selected.'>'.htmlspecialchars($row_cat['name']).'</option>';
               }
               // Fallback : si la catégorie actuelle n'est pas dans la table, on l'affiche quand même
               if(!$cats_exist){
                  echo '<option value="'.htmlspecialchars($fetch_products['category']).'" selected>'.htmlspecialchars($fetch_products['category']).'</option>';
               }
            ?>
         </select>
         
         <span style="font-size: 1.6rem; color: var(--chocolate); font-weight: bold;">Mettre à jour l'image</span>
         <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp" style="width: 100%; margin: 1rem 0;">
         
         <div class="flex-btn">
            <input type="submit" value="Mettre à jour" class="btn" name="update">
            <a href="products.php" class="option-btn">Retour</a>
         </div>
      </form>
   </div>
   <?php
         }
      }else{
         echo '<p class="empty">aucun produit ajouté pour le moment !</p>';
      }
   ?>

</section>

<!-- section de mise à jour du produit se termine -->

<!-- lien fichier js personnalisé -->
<script src="../js/admin_script.js"></script>

</body>
</html>