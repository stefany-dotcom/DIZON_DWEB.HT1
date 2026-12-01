<!--

NAME : DIZON, STEFANY GEIER A.
BLOCK : WD - 201

ACTIVITY : HANDS-ON TEST1

-->

<?php
$username = "Stefany";
$pagbati = "Hello!, " . $username;

$offer = ["Lilies Bouquet", 5, 30, 25];
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

?>

<?php require 'header.php'; ?>

<div class="Saving-circle">Save $<?= $saving ?></div>

<h2>MULTI-BUY OFFER</h2>
<p><?= $pagbati ?></p>
<p>Buy <?= $offer[1] ?> <?= $offer[0] ?>s for $<?= $offer_price ?> (usual price $<?= $reg_price ?>)</p>

<?php include 'footer.php'; ?>

