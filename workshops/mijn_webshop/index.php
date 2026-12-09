<!doctype html>
<html lang="nl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shapes.inc</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alegreya+SC:ital,wght@0,400;0,500;0,700;0,800;0,900;1,400;1,500;1,700;1,800;1,900&family=Odor+Mean+Chey&family=Playwrite+AR:wght@100..400&family=Playwrite+DK+Loopet:wght@100..400&display=swap" rel="stylesheet">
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
