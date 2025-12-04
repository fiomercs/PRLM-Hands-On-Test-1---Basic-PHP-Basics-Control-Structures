<?php 
$user = "Fiona";
$pagbati = "Hello, " . $user;

$offer = ["Red Velvet Creamcheese", 3, 6, 4.5,];
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

include("header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crumble Cookie</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h2><?= $pagbati ?>!</h2>
    <div class="saving-circle">
        Save $<?= $saving ?>
    </div>

    <div class ="offer-box">
        <p>Buy <strong><?= $offer[1] ?></strong> packs off <strong><?= $offer[0] ?></strong>
            and enjoy a special discount!</p>
        <p> Discounted Price: <strong><?= $offer_price ?></strong><br>
            Regular Price: <strong>$<?= $reg_price?></strong></p>
    </div>
</body>
</html>

<?php 
include("footer.php");
?>
