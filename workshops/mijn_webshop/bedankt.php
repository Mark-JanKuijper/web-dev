
<!DOCTYPE html>
<html lang="nl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>detail</title>
  <link rel="stylesheet" href="style.css">
</head>


<?php 
include "includes/db.php"; 

// html special chars is there to ensure safety for the website
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1);

$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch()
?>

<?php include "includes/header.php"; ?>

 <div class="bedankt_text">
  <p><a href="index.php">&larr; Terug naar webshop</a></p>

  <h2>Bedankt, <?php echo $voornaam; ?>!</h2>
  <p>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p>

  <?php $totaal = $aantal * $product['prijs']; ?>
  <p>
    Aantal: <?php echo htmlspecialchars($aantal); ?><br>
    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
  </p>
 </div>

<?php include "includes/footer.php"; ?>