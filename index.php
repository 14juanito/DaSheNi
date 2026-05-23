<?php

include 'components/connect.php';
 
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Accueil</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body style="background-color: #f9f9f9ff;">

<?php include 'components/user_header.php'; ?>

<section class="hero">

   <div class="swiper hero-slider">

      <div class="swiper-wrapper">

         <div class="swiper-slide slide">
            <div class="content">
               <span>Osez l'élégance</span>
               <h3>Parfums de Luxe</h3>
               <p>Découvrez notre collection exclusive de parfums et accessoires haut de gamme</p>
               <a href="menu.php" class="btn">Voir la collection</a>
            </div>
            <div class="image">
               <img src="images/ban.png" alt="">
            </div>
         </div>

         

      </div>

      <div class="swiper-pagination"></div>

   </div>

</section>

<section class="video-container">
   <h1 class="title">L'Art de l'Élégance</h1>
   <div class="video-box">
      <video src="images/Vid-1.mp4" loop muted autoplay playsinline></video>
      <div class="content">
         <h3>Découvrez notre univers</h3>
         <p>Une expérience sensorielle unique, entre luxe et raffinement.</p>
      </div>
   </div>
</section>

<section class="category">

   <h1 class="title">Nos Catégories</h1>

   <div class="box-container">

      <?php
         $select_cats = $conn->prepare("SELECT * FROM `categories` ORDER BY name ASC");
         $select_cats->execute();
         if($select_cats->rowCount() > 0){
            while($fetch_cat = $select_cats->fetch(PDO::FETCH_ASSOC)){
               $cat_name = $fetch_cat['name'];
               $icon = 'fa-tag';
               if(stripos($cat_name, 'parfum') !== false) $icon = 'fa-spray-can';
               elseif(stripos($cat_name, 'maison') !== false) $icon = 'fa-house-chimney';
               elseif(stripos($cat_name, 'voiture') !== false) $icon = 'fa-car-side';
               elseif(stripos($cat_name, 'lunette') !== false) $icon = 'fa-glasses';
      ?>
      <a href="category.php?category=<?= htmlspecialchars($cat_name); ?>" class="box">
         <i class="fa-solid <?= $icon; ?>"></i>
         <h3><?= htmlspecialchars($cat_name); ?></h3>
      </a>
      <?php
            }
         }else{
            echo '<p class="empty">Aucune catégorie disponible !</p>';
         }
      ?>

   </div>

</section>

<section class="products">

   <h1 class="title">Produits Vedettes</h1>

   <div class="box-container">

      <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="box">
         <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
         <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
         <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fa-solid fa-eye"></a>
         <button type="submit" class="fa-solid fa-shopping-cart" name="add_to_cart"></button>
         <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
         <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
         <div class="name"><?= $fetch_products['name']; ?></div>
         <div class="flex">
            <div class="price"><span>$</span><?= $fetch_products['price']; ?></div>
            <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2">
         </div>
      </form>
      <?php
            }
         }else{
            echo '<p class="empty">aucun produit ajouté pour le moment !</p>';
         }
      ?>

   </div>

   <div class="more-btn">
      <a href="menu.php" class="btn">Voir tout</a>
   </div>

</section>

<?php include 'components/footer.php'; ?>

<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".hero-slider", {
   loop:true,
   grabCursor: true,
   effect: "flip",
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
});

</script>

</body>
</html>
