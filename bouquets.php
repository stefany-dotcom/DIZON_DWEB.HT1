<!--

NAME : DIZON, STEFANY GEIER A.
BLOCK : WD - 201

ACTIVITY : HANDS-ON TEST1

-->

<?php
$user = "Stefany";
$greet = "Hello!";
if ($user) {
    $greet = "Welcome back, " . $user;
}
$product = "Bouquet";
$cost = 10;

$totals = [];
for ($counter = 1; $counter <= 15; $counter++) {
    $subtotal = $cost * $counter;
    $discount = ($cost / 100) * ($counter * 4);
    $totals[$counter] = $subtotal - $discount;
}
?>
<?php require 'header.php'; ?>
<p><?= $greet ?></p>
<h2><?= strtoupper($product) ?> DISCOUNTS</h2>

<table>
<tr>
    <th>PACKS</th>
    <th>Price</th>
</tr>
<?php foreach ($totals as $quantity => $price) { ?>
<tr>
    <td><?= $quantity ?> pack<?= ($quantity == 1) ? '' ; 's' ?></td>
    <td>$<?= number_format($price, 2) ?></td>
</tr>
<?php } ?>
</table>

<?php include 'footer.php'; ?>