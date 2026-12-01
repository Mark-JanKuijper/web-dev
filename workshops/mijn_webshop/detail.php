<!DOCTYPE html>
<html lang="nl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>detail</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div id="container">

    <div id="head_detail">
      <?php 
      // this whole thing is for the database to get all the necesary information form.
      include "includes/db.php";
      // $_get goes and request something from the database
      $id = $_GET['id'] ?? 0;
      $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
      $stmt->execute([$id]);
      $product = $stmt->fetch();
      ?>
      <?php include "includes/header.php"?>
      <div id="return"><a href="index.php">&larr; back</a></div>
    </div>

    <?php if ($product) { ?>
    <div id="product_detail">
      <div id="content_detail"><img src="images/1x/<?php echo$product['afbeelding']; ?>" alt="<?php echo$product['naam'] ?>"></div>
      <div id="info">
        <p><?php echo $product['naam'] ?></p>
        <h2><?php echo $product['omschrijving']; ?></h2>
        <div id="price">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></div>
        <div id="buy">
          <a href="bestellen.php?id=<?php echo$product['id']; ?>" >Bestellen</a>
        </div>
      </div>
    </div>

    <!-- this here is to make sure that it doenst crash when a page is selected that doesnt exist -->
    <?php } else { ?>
    <p>dit product bestaat niet</p>
    <?php } ?>

    <?php include "includes/footer.php"?>

  </div>

</body>

</html>