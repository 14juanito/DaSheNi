<?php

include '../components/connect.php';

session_start();

if(isset($_SESSION["admin_id"])){ $admin_id = $_SESSION["admin_id"]; }else{ $admin_id = ""; }

if(empty($admin_id)){
   header("location:admin_login.php");
   exit();
}

// ── Ajout de produit ────────────────────────────────────────────────────
if(isset($_POST['add_product'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $category = $_POST['category'];
   $category = filter_var($category, FILTER_SANITIZE_STRING);

   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = '../uploaded_img/'.$image;

   $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
   $select_products->execute([$name]);

   if($select_products->rowCount() > 0){
      $message[] = 'Le nom du produit existe déjà !';
   }else{
      if($image_size > 2000000){
         $message[] = "La taille de l'image est trop grande";
      }else{
         move_uploaded_file($image_tmp_name, $image_folder);
         $insert_product = $conn->prepare("INSERT INTO `products`(name, category, price, image) VALUES(?,?,?,?)");
         $insert_product->execute([$name, $category, $price, $image]);
         $message[] = 'Nouveau produit ajouté !';
      }
   }
}

// ── Suppression de produit ───────────────────────────────────────────────
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_product_image = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
   $delete_product_image->execute([$delete_id]);
   $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
   if($fetch_delete_image && file_exists('../uploaded_img/'.$fetch_delete_image['image'])){
      unlink('../uploaded_img/'.$fetch_delete_image['image']);
   }
   $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ?");
   $delete_product->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   header('location:products.php');
}

// ── Ajout de catégorie ───────────────────────────────────────────────────
if(isset($_POST['add_category'])){
   $cat_name = trim($_POST['cat_name']);
   $cat_name = filter_var($cat_name, FILTER_SANITIZE_STRING);
   if(!empty($cat_name)){
      $check_cat = $conn->prepare("SELECT * FROM `categories` WHERE name = ?");
      $check_cat->execute([$cat_name]);
      if($check_cat->rowCount() > 0){
         $message[] = 'Cette catégorie existe déjà !';
      }else{
         $insert_cat = $conn->prepare("INSERT INTO `categories`(name) VALUES(?)");
         $insert_cat->execute([$cat_name]);
         $message[] = "Catégorie \"$cat_name\" ajoutée !";
      }
   }
}

// ── Suppression de catégorie ─────────────────────────────────────────────
if(isset($_GET['delete_cat'])){
   $delete_cat_id = $_GET['delete_cat'];
   $delete_cat = $conn->prepare("DELETE FROM `categories` WHERE id = ?");
   $delete_cat->execute([$delete_cat_id]);
   header('location:products.php');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Produits — Admin DaSheNi</title>

   <!-- font awesome cdn -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- fichier css admin -->
   <link rel="stylesheet" href="../css/admin_style.css">

   <style>
      /* ─── Panneau catégories ─── */
      .categories-panel {
         background: #fff;
         border: .1rem solid rgba(0,0,0,.1);
         border-radius: .8rem;
         padding: 2.5rem;
         max-width: 120rem;
         margin: 2rem auto;
         box-shadow: 0 2px 12px rgba(0,0,0,.05);
      }
      .categories-panel h3 {
         font-size: 2rem;
         color: var(--chocolate, #1f110c);
         margin-bottom: 1.5rem;
         border-bottom: 2px solid #d4af37;
         padding-bottom: .8rem;
      }
      .cat-add-row {
         display: flex;
         gap: 1rem;
         margin-bottom: 2rem;
         flex-wrap: wrap;
      }
      .cat-add-row input {
         flex: 1;
         min-width: 200px;
         padding: 1rem 1.5rem;
         border: .1rem solid rgba(0,0,0,.2);
         border-radius: .5rem;
         font-size: 1.5rem;
         outline: none;
      }
      .cat-add-row input:focus { border-color: #d4af37; }
      .cat-add-row button {
         padding: 1rem 2.5rem;
         background: #d4af37;
         color: white;
         border: none;
         border-radius: .5rem;
         font-size: 1.5rem;
         font-weight: bold;
         cursor: pointer;
         transition: background .2s;
         white-space: nowrap;
      }
      .cat-add-row button:hover { background: #1f110c; }
      .cat-tags {
         display: flex;
         flex-wrap: wrap;
         gap: .8rem;
      }
      .cat-tag {
         display: inline-flex;
         align-items: center;
         gap: .6rem;
         background: #f5f0e8;
         border: .1rem solid #d4af37;
         border-radius: 5rem;
         padding: .5rem 1.2rem;
         font-size: 1.4rem;
         color: #1f110c;
         font-weight: 500;
      }
      .cat-tag a {
         color: #c0392b;
         text-decoration: none;
         font-size: 1.2rem;
         line-height: 1;
         font-weight: bold;
         transition: transform .2s;
         display: inline-flex;
      }
      .cat-tag a:hover { transform: scale(1.3); }
      .cat-count {
         font-size: 1.3rem;
         color: #999;
         margin-top: 1rem;
      }
   </style>

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- ═══ Messages ═══ -->
<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<div class="message"><span>'.$msg.'</span><i class="fas fa-times" onclick="this.parentElement.remove()"></i></div>';
   }
}
?>

<!-- ═══ PANNEAU : Gestion des catégories ═══ -->
<div class="categories-panel">
   <h3><i class="fas fa-tags"></i> Gestion des catégories</h3>

   <!-- Formulaire ajout catégorie -->
   <form action="" method="POST">
      <div class="cat-add-row">
         <input type="text" name="cat_name" placeholder="Nom de la nouvelle catégorie…" maxlength="100" required>
         <button type="submit" name="add_category">
            <i class="fas fa-plus"></i> Ajouter
         </button>
      </div>
   </form>

   <!-- Liste des catégories existantes -->
   <?php
      $list_cats = $conn->prepare("SELECT * FROM `categories` ORDER BY name ASC");
      $list_cats->execute();
      $all_cats = $list_cats->fetchAll(PDO::FETCH_ASSOC);
      $cat_count = count($all_cats);
   ?>
   <div class="cat-tags">
      <?php if($cat_count > 0): ?>
         <?php foreach($all_cats as $cat): ?>
            <span class="cat-tag">
               <i class="fas fa-tag"></i>
               <?= htmlspecialchars($cat['name']); ?>
               <a href="products.php?delete_cat=<?= $cat['id']; ?>"
                  onclick="return confirm('Supprimer la catégorie &quot;<?= htmlspecialchars($cat['name']); ?>&quot; ?');"
                  title="Supprimer cette catégorie">
                  <i class="fas fa-times-circle"></i>
               </a>
            </span>
         <?php endforeach; ?>
      <?php else: ?>
         <p style="color:#999; font-size:1.4rem;">Aucune catégorie. Ajoutez-en une ci-dessus.</p>
      <?php endif; ?>
   </div>
   <p class="cat-count"><i class="fas fa-layer-group"></i> <?= $cat_count; ?> catégorie(s) au total</p>
</div>

<!-- ═══ SECTION : Ajouter un produit ═══ -->
<section class="add-products">

   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Ajouter un produit</h3>
      <input type="text" required placeholder="entrez le nom du produit" name="name" maxlength="100" class="box">
      <input type="number" min="0" max="9999999999" required placeholder="entrez le prix du produit" name="price" onkeypress="if(this.value.length == 10) return false;" class="box">
      <select name="category" class="box" required>
         <option value="" disabled selected>Sélectionnez une catégorie</option>
         <?php
            $load_cats = $conn->prepare("SELECT * FROM `categories` ORDER BY name ASC");
            $load_cats->execute();
            while($row = $load_cats->fetch(PDO::FETCH_ASSOC)){
               echo '<option value="'.htmlspecialchars($row['name']).'">'.htmlspecialchars($row['name']).'</option>';
            }
         ?>
      </select>
      <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp" required>
      <input type="submit" value="ajouter le produit" name="add_product" class="btn">
   </form>

</section>

<!-- ═══ SECTION : Liste des produits ═══ -->
<section class="show-products" style="padding-top: 0;">

   <div class="box-container">

   <?php
      $show_products = $conn->prepare("SELECT * FROM `products`");
      $show_products->execute();
      if($show_products->rowCount() > 0){
         while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){  
   ?>
   <div class="box">
      <img src="../uploaded_img/<?= $fetch_products['image']; ?>" alt="">
      <div class="flex">
         <div class="price"><span>$</span><?= $fetch_products['price']; ?><span>/-</span></div>
         <div class="category">
            <?php
               $cat = $fetch_products['category'];
               $icon = 'fa-tag';
               if($cat == 'Parfums') $icon = 'fa-spray-can';
               elseif(stripos($cat, 'maison') !== false) $icon = 'fa-house-chimney';
               elseif(stripos($cat, 'voiture') !== false) $icon = 'fa-car-side';
               elseif(stripos($cat, 'lunettes') !== false) $icon = 'fa-glasses';
            ?>
            <i class="fas <?= $icon; ?>"></i> <?= htmlspecialchars($cat); ?>
         </div>
      </div>
      <div class="name"><?= htmlspecialchars($fetch_products['name']); ?></div>
      <div class="flex-btn">
         <a href="update_product.php?update=<?= $fetch_products['id']; ?>" class="option-btn">Mettre à jour</a>
         <a href="products.php?delete=<?= $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('supprimer ce produit ?');">Supprimer</a>
      </div>
   </div>
   <?php
         }
      }else{
         echo '<p class="empty">Aucun produit ajouté pour le moment !</p>';
      }
   ?>

   </div>

</section>

<!-- lien fichier js admin -->
<script src="../js/admin_script.js"></script>

</body>
</html>