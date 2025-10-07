<?php 
     echo "Hello";
     echo "<br>";
?>

<!-- Constant --> 

<?php 
define("NAME", "Masud");



define("AMOUNT", 20);

echo NAME;
echo "<br>";
echo AMOUNT;
echo "<br>";

?>

<?php 

define("NAMES", "Rana");
$amount = 20;
echo "Your name is: " . NAMES . ", Amount is: $amount";
echo "<br>";
echo "Your name is: " . NAMES; // ata beshi use hoy
echo "<br>";
?>

<!-- another way to print constant variable -->
<?php 

define("PRODUCT_NAME", "Apple");

echo constant("PRODUCT_NAME") . "<br>";  // . "<br>" for break

?>

<!-- Use of double dollar ($) -->

<?php
define("YOUR_NAME", "Masud Rana");

$amount = 20;
$text = "amount";
echo "Your Price is: " . $$text . "<br>"; // here output showing 20

$texts = "constant";

echo "Your Name is: " . $texts("YOUR_NAME");

?>