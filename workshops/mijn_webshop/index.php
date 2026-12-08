<!doctype html>
<html lang="nl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shapes.inc</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>

  <!-- hier calls de header php file van includes -->
    <?php include "includes/header.php" ?>

  <?php 
  include "includes/db.php";
  // ik begrijp dit niet helemaal
  // ik zal dit proberen om te uitleggen
  // $producten is een variabel
  // ik ga eventjes engels hier gebruiken
  // it wil call to producten from the database
  // then it use that info from the database to set everything up
  // the images, name , prijs , info all that jazz
  $producten = $pdo->query("SELECT * FROM producten")->fetchAll();
  ?>
  

<div class="producten">
  <!-- foreach makes it so that each products get placed -->
  <?php foreach ($producten as $product) { ?>
  <div class="content">
    <!-- echo in php means that wat ever nxt up is comes out as text or images so in this case is it an image -->
     <!-- arrays work essentially the same as in javascript -->
    <div class="foto"><img src="images/1x/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam'] ?>"></div>
    <div class="name"><?php echo $product['naam']; ?></div>
    <!-- number format i believe pressents the numbers in a way. -->
     <!-- voor example in the database you cant really use , (comma)  -->
      <!-- but you can use it here by saying that it should place the comma -->
    <div class="price">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></div>
    <div class="info_koop"><a href="detail.php?id=<?php echo $product['id']; ?>">Info/Koop</a></div>
  </div>
  <?php } ?>
</div>

      <?php include "includes/footer.php" ?>

  </body>
</html>
