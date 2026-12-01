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
      include "includes/db.php";
      $id = $_GET['id'] ?? 0;
      $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
      $stmt->execute([$id]);
      $product = $stmt->fetch();
       ?>
      <?php include "includes/header.php"?>
      <!-- &larr is arrow facing left -->
      <div id="return"><a href="index.php">&larr; back</a></div>
    </div>

    <div id="product_detail">
      <div id="content_detail"><img src="images/1x/<?php echo$product['afbeelding']; ?>" alt="Circle"></div>
      <div id="info">
        <p><?php echo $product['naam'] ?></p>
        <h2><?php echo $product['omschrijving']; ?>
        </h2>
        <div id="price">&euro; <?php echo number_format($product['prijs'], 2, ",", "."); ?></div>
      </div>
    </div>
    
    <!-- this here is the formulier  -->
     <!-- post here makes it so that it send the user anynosmously -->
    <form action="bedankt.php" method="post" class="formulier">
    <input type="hidden" name="product_id" value="<?php echo$product['id']; ?>">
    
    <h2>Bestellen <?php echo $product['naam']; ?></h2>
    <!-- labels and inputs -->
        <div class="veld">
          <!-- labels are for text above inputs and need be connected to inputs via the for  -->
            <label for="voornaam">Voornaam</label>
            <!-- and the inputs have a type, naam, id and placeholder oh en can be required -->
             <!-- inputs can be alot of things. like text, email number etc -->
              <!-- name and id are i think for the connecting to the label -->
               <!-- placeholder is for placeholder (shocking) -->
                <!-- required is saying that it should be fulled in before completing the order -->
            <input type="text" name="voornaam" id="voornaam" placeholder="Bijvoorbeeld: Jose" required>
        </div>

        <div class="veld">
            <label for="achternaam">Achternaam</label>
            <input type="text" name="achternaam" id="achternaam" required>
        </div>

        <div class="veld">
            <label for="email">E-mailadres</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class="veld">
            <label for="aantal">Aantal</label>
            <!-- min is the minimum number and max is the maximal number that the input can accept -->
             <!-- value is just the base number already fulled in the form -->
            <input type="number" name="aantal" id="aantal" min="1" max="99" value="1" required>
        </div>

        <div class="veld vinkje">
          <!-- check box is a box that you have to fil in -->
            <input type="checkbox" name="voorwaarden" id="voorwaarden" required>
            <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
        </div>

        <input type="submit" value="Bestelling plaatsen" class="knop">
        
    </form>



    <?php include "includes/footer.php"?>

  </div>

</body>

</html>