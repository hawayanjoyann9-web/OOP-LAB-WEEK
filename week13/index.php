<?php

require_once 'staticClasses.php';

echo "===== WEEK 13: STATIC METHODS =====<br><br>";

// STATIC UTILITY METHODS
echo "===== STATIC UTILITIES =====<br>";

echo Utility::formatMoney(1500) . PHP_EOL;

$email = "student@gmail.com";

if (Utility::validateEmail($email)) {
    echo "Valid email address." . "<br>";
} else {
    echo "Invalid email address.";
}

echo "Discounted Price: "
    . Utility::formatMoney(
        Utility::calculateDiscount(2000, 10)
    ) . "<br>";


// STATIC FACTORY METHOD 1
echo "<br>===== STUDENT FACTORY METHODS =====<br>";

$student1 = Student::fromArray([
    'name' => 'Joy Ann',
    'year' => 2
]);

echo $student1->describe() . "<br>";


// STATIC FACTORY METHOD 2
$student2 = Student::freshman('Allison');

echo $student2->describe() . "<br>";


// INTEGRATION INTO TWO CLASSES
echo "<br>===== INVOICE =====<br>";

$invoice = new Invoice(3500);

echo "Invoice Total: " . $invoice->receipt() . "<br>";


echo "<br>===== PRODUCT =====<br>";

$product = new Product("Laptop", 25000);

echo $product->discountedPrice(10) . "<br>";


// EVALUATION
echo "<br>===== EVALUATION =====<br>";

echo "1. Static methods help organize reusable functions.<br>";
echo "2. They can be called without creating an object.<br>";
echo "3. Utility methods make calculations easier.<br>";
echo "4. Factory methods provide another way to create objects.<br>";
echo "5. Private constructors control how objects are created.<br>";
echo "6. Static methods can make code harder to test when overused.<br>";
echo "7. They can create dependencies that are difficult to replace.<br>";
echo "8. Instance methods are better when working with object data.<br>";

?>
