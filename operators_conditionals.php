<?php
//Simple budget calculator

$budget = 5000;

$groceries = 1500;
$transport = 800;
$entertainment = 500;

$remaining = $budget - $groceries - $transport - $entertainment;

echo "Total Budget: R" . $budget . "<br>";
echo "Remaining Balance: R" . $remaining;

?>

<?php
//AGE CATEGORY CHECK

$age = 20;

if ($age < 12) {
    echo "Child";
} elseif ($age >= 13 && $age <= 17) {
    echo "Teen";
} elseif ($age >= 18 && $age <= 64) {
    echo "Adult";
} elseif ($age >= 65) {
    echo "Senior";
} else {
    echo "Invalid age";
}

?>



<?php
//SIMPLE INTEREST CALCULATOR

$principal = 10000;
$rate = 5;
$time = 3;

$interest = $principal * ($rate / 100) * $time;
$totalAmount = $principal + $interest;

echo "Simple Interest: R" . $interest . "<br>";
echo "Total Amount: R" . $totalAmount;

?>


<?php
//LOGICAL OPERATOR PRACTICE

$age = 25;
$registeredToVote = true;

if ($age >= 18 && $age <= 35 && $registeredToVote == true) {
    echo "Eligible to vote.";
} else {
    echo "Not eligible to vote.";
}

?>

<?php

//DYNAMIC DISCOUNT CALCULATOR

$purchaseAmount = 1200;

if ($purchaseAmount > 1000) {
    $discount = 10;
} elseif ($purchaseAmount >= 500 && $purchaseAmount <= 999) {
    $discount = 5;
} elseif ($purchaseAmount >= 250 && $purchaseAmount <= 499) {
    $discount = 2;
} else {
    $discount = 0;
}

$discountAmount = $purchaseAmount * ($discount / 100);
$finalAmount = $purchaseAmount - $discountAmount;

echo "Purchase Amount: R" . $purchaseAmount . "<br>";
echo "Discount: " . $discount . "%<br>";
echo "Discount Amount: R" . $discountAmount . "<br>";
echo "Final Amount: R" . $finalAmount;

?>