<?php

require_once 'interfacesTraits.php';

echo "===== WEEK 12: INTERFACES AND TRAITS ===== <br><br>";

// POLYMORPHISM
$payments = [
    new CashPayment(),
    new GCashPayment(),
    new BankTransfer()
];

// LOOP THROUGH IMPLEMENTATIONS
foreach ($payments as $payment) {
    $cashier = new Cashier($payment);

    echo $cashier->checkout(1500) . "<br>";

    if ($payment instanceof Trackable) {
        echo $payment->trackingInfo() . "<br>";
    }

    echo "-----------------------------------------<br>";
}

// TRAITS USED BY UNRELATED CLASSES
echo "<br>===== TRAIT REUSE =====<br>";

$invoice = new Invoice();
$invoice->log("Invoice created.<br>");

$student = new Student();
$student->log("Student record saved.<br>");

// TRAIT CONFLICT RESOLUTION
echo "<br>===== TRAIT CONFLICT =====<br>";

$report = new Report();

$report->log("Report saved.<br>");
$report->logByEmail("Report sent through email.");

?>