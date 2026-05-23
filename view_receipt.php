<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:login.php');
};

if(isset($_GET['get_id'])){
   $get_id = $_GET['get_id'];
}else{
   $get_id = '';
   header('location:orders.php');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Reçu de Paiement - DaSheNi</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <style>
      :root {
         --chocolate: #1f110c;
         --gold: #d4af37;
         --white: #fff;
         --light-bg: #f5f5f5;
         --black: #333;
         --border: .1rem solid rgba(0,0,0,.1);
      }

      * {
         font-family: 'Poppins', sans-serif;
         margin: 0; padding: 0;
         box-sizing: border-box;
      }

      body {
         background-color: var(--light-bg);
         padding: 20px;
      }

      .receipt-container {
         max-width: 800px;
         margin: 0 auto;
         background-color: var(--white);
         padding: 40px;
         border: var(--border);
         box-shadow: 0 5px 15px rgba(0,0,0,.05);
         border-radius: 10px;
      }

      .header {
         display: flex;
         justify-content: space-between;
         align-items: center;
         border-bottom: 2px solid var(--gold);
         padding-bottom: 20px;
         margin-bottom: 30px;
      }

      .header .logo {
         font-size: 30px;
         color: var(--chocolate);
         font-weight: bold;
         text-decoration: none;
      }

      .header .logo span {
         color: var(--gold);
      }

      .header .order-info {
         text-align: right;
      }

      .header .order-info h2 {
         font-size: 20px;
         color: var(--chocolate);
         margin-bottom: 5px;
      }

      .header .order-info p {
         font-size: 14px;
         color: #666;
      }

      .details-grid {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 30px;
         margin-bottom: 40px;
      }

      .details-box h3 {
         font-size: 16px;
         color: var(--gold);
         text-transform: uppercase;
         margin-bottom: 10px;
         border-bottom: 1px solid #eee;
         padding-bottom: 5px;
      }

      .details-box p {
         font-size: 15px;
         color: var(--black);
         line-height: 1.6;
      }

      table {
         width: 100%;
         border-collapse: collapse;
         margin-bottom: 30px;
      }

      table th {
         background-color: var(--chocolate);
         color: var(--white);
         padding: 12px;
         text-align: left;
         font-size: 14px;
      }

      table td {
         padding: 12px;
         border-bottom: 1px solid #eee;
         font-size: 14px;
         color: var(--black);
      }

      .total-section {
         text-align: right;
         margin-top: 20px;
      }

      .total-section p {
         font-size: 18px;
         color: var(--black);
         margin-bottom: 5px;
      }

      .total-section p span {
         font-weight: bold;
         color: var(--chocolate);
         font-size: 22px;
         margin-left: 10px;
      }

      .footer {
         text-align: center;
         margin-top: 50px;
         padding-top: 20px;
         border-top: 1px solid #eee;
         font-size: 14px;
         color: #888;
      }

      .btn-print {
         display: inline-block;
         margin-top: 20px;
         padding: 10px 25px;
         background-color: var(--gold);
         color: var(--white);
         text-decoration: none;
         border-radius: 5px;
         font-weight: bold;
         cursor: pointer;
         border: none;
      }

      .btn-print:hover {
         background-color: var(--chocolate);
      }

      @media print {
         .btn-print, .no-print {
            display: none;
         }
         body {
            background-color: white;
            padding: 0;
         }
         .receipt-container {
            box-shadow: none;
            border: none;
            width: 100%;
            max-width: 100%;
         }
      }
   </style>
</head>
<body>

   <div class="receipt-container">
      <?php
         $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE id = ? AND user_id = ?");
         $select_orders->execute([$get_id, $user_id]);
         if($select_orders->rowCount() > 0){
            $fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC);
      ?>
      <div class="header">
         <a href="index.php" class="logo">DaSheNi<span>.</span></a>
         <div class="order-info">
            <h2>REÇU DE COMMANDE</h2>
            <p>Code: <b><?= $fetch_orders['order_code']; ?></b></p>
            <p>Date: <?= $fetch_orders['placed_on']; ?></p>
         </div>
      </div>

      <div class="details-grid">
         <div class="details-box">
            <h3>Facturé à :</h3>
            <p><b><?= $fetch_orders['name']; ?></b></p>
            <p><?= $fetch_orders['email']; ?></p>
            <p><?= $fetch_orders['number']; ?></p>
         </div>
         <div class="details-box">
            <h3>Adresse de livraison :</h3>
            <p><?= $fetch_orders['address']; ?></p>
         </div>
      </div>

      <div class="details-box" style="margin-bottom: 20px;">
         <h3>Mode de Paiement :</h3>
         <p><?= $fetch_orders['method']; ?></p>
      </div>

      <table>
         <thead>
            <tr>
               <th>Désignation des Articles</th>
               <th style="text-align: right;">Total</th>
            </tr>
         </thead>
         <tbody>
            <?php
               // The products are stored as a string in total_products
               // We need to parse them if possible, or just display the string
               // The string format is: Product (Price x Qty) - ...
               $products = explode(' - ', trim($fetch_orders['total_products'], ' - '));
               foreach($products as $product){
                  if(!empty($product)){
                     // Try to separate name and details
                     $parts = explode(' (', $product);
                     $name = $parts[0];
                     $details = isset($parts[1]) ? '(' . $parts[1] : '';
            ?>
            <tr>
               <td><?= $name; ?> <small style="color:#666;"><?= $details; ?></small></td>
               <td style="text-align: right;">--</td>
            </tr>
            <?php
                  }
               }
            ?>
         </tbody>
      </table>

      <div class="total-section">
         <p>Montant Total <span>$<?= $fetch_orders['total_price']; ?></span></p>
      </div>

      <div class="footer">
         <p>Merci pour votre confiance chez <strong>DaSheNi</strong> !</p>
         <p style="margin-top:.5rem;">Pour toute question, contactez-nous :</p>
         <p style="margin-top:.4rem; font-size:15px; font-weight:600; color:#444;">
            <i class="fa-solid fa-phone"></i> +243 836 768 731
         </p>
         <a href="https://wa.me/+243836768731?text=Bonjour%20DaSheNi%2C%20j%27ai%20une%20question%20concernant%20ma%20commande." target="_blank"
            style="display:inline-flex; align-items:center; gap:.5rem; background-color:#25D366; color:#fff; padding:.7rem 1.8rem; border-radius:5rem; font-size:14px; font-weight:bold; text-decoration:none; margin-top:.8rem;"
            class="no-print">
            <i class="fa-brands fa-whatsapp"></i> Nous contacter sur WhatsApp
         </a>
         <p style="margin-top:.8rem; font-size:13px; color:#aaa;">DaSheNi &mdash; Parfums &amp; Art de Vivre</p>
      </div>

      <center class="no-print">
         <button onclick="window.print();" class="btn-print"><i class="fa-solid fa-print"></i> Imprimer le Reçu</button>
         <a href="orders.php" class="btn-print" style="background-color: var(--chocolate);">Retour</a>
      </center>

      <?php
         }else{
            echo '<p class="empty">Commande introuvable !</p>';
         }
      ?>
   </div>

</body>
</html>
