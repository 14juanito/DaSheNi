<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>À propos de DaSheNi</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body> 
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<div class="heading">
   <h3>À Propos de Nous</h3>
   <p><a href="index.php">Accueil</a> <span> / À propos</span></p>
</div>

<!-- about section starts  -->

<section class="about">

   <div class="row">

      <div class="image">
         <img src="images/about-img.svg" alt="">
      </div>

      <div class="content">
         <h3>Pourquoi nous choisir?</h3>
         <p>DaSheNi est votre destination privilégiée pour les parfums de luxe et les accessoires haut de gamme. Nous offrons une sélection exclusive de produits premium, soigneusement choisis pour leur qualité et leur originalité. Notre engagement envers l'excellence et le service personnalisé nous distingue. Chaque client reçoit des conseils avisés pour trouver les produits qui correspondent parfaitement à son style. Osez l'élégance avec DaSheNi, votre signature de style.</p>
         <a href="menu.php" class="btn">Voir nos produits</a>
      </div>

   </div>

</section>

<!-- about section ends -->

<!-- steps section starts  -->

<section class="steps">

   <h1 class="title">Nos Avantages</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/step-1.png" alt="">
         <h3>Qualité Premium</h3>
         <p>Des produits de grandes marques et collections exclusives sélectionnés avec soin pour vous.</p>
      </div>

      <div class="box">
         <img src="images/step-2.png" alt="">
         <h3>Livraison Rapide</h3>
         <p>Recevez vos commandes rapidement et en toute sécurité, partout où vous êtes.</p>
      </div>

      <div class="box">
         <img src="images/step-3.png" alt="">
         <h3>Service Personnalisé</h3>
         <p>Nos conseillers sont là pour vous guider et vous recommander les meilleurs produits.</p>
      </div>

   </div>

</section>

<!-- steps section ends -->

<!-- reviews section starts  -->


<!-- reviews section ends -->



















<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->=






<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".reviews-slider", {
   loop:true,
   grabCursor: true,
   spaceBetween: 20,
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
   breakpoints: {
      0: {
      slidesPerView: 1,
      },
      700: {
      slidesPerView: 2,
      },
      1024: {
      slidesPerView: 3,
      },
   },
});

</script>

</body>
</html>