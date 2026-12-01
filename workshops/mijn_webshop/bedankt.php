
<?php 
include "includes/db.php"; 

// html special chars is there to ensure safety for the website
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1);

$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch()
?>

<p><a href="index.php">&larr; Terug naar webshop</a></p>

<?php include "includes/header.php"; ?>

<h2>Bedankt, <?php echo $voornaam; ?>!</h2>
<p>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p>

<?php $totaal = $aantal * $product['prijs']; ?>
<p>
    Aantal: <?php echo htmlspecialchars($aantal); ?><br>
    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
</p>

<?php include "includes/footer.php"; ?>