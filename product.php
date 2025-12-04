<?php 
$user = "Fiona";
$pagbati = "Hello, " . $user;

if(!empty($user)) {
    $greet = "Hello, " . $user;
}

$product = "Red Velvet Creamcheese Cookies";
$cost = 10;
$totals = [];

for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($subtotal / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}

require("header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dulce Cielo</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2><?= $pagbati ?></h2>
    <h3>Prices for <?= $product ?></h3>
    <table border= "1" cellpadding ="10">
        <tr>
            <th> Quantity</th>
            <th>Price After Discount</th>
        </tr>
        <?php foreach ($totals as $quantity => $price): ?>
        <tr>
            <td>
                <?= $quantity ?>
                <?= ($quantity == 1) ? "pack" : "packs" ?>
            </td>
            <td>$<?= number_format($price, 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

<?php
include("footer.php");
?>

