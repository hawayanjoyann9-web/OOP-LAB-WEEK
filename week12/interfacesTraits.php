<?php

// MAIN INTERFACE
interface Payable {
    public function pay(float $amount): string;
    public function receiptPrefix(): string;
}

// SECOND INTERFACE
interface Trackable {
    public function trackingInfo(): string;
}

// TRAIT: supplies an interface method
trait PaymentReceiptTrait {
    public function receiptPrefix(): string {
        return 'PAY';
    }
}

// TRAIT 1
trait FileLogger {
    public function log(string $message): void {
        echo "File Log: " . $message . PHP_EOL;
    }
}

// TRAIT 2
trait EmailLogger {
    public function log(string $message): void {
        echo "Email Log: " . $message . PHP_EOL;
    }
}

// FIRST IMPLEMENTATION
class CashPayment implements Payable {
    use PaymentReceiptTrait;

    public function pay(float $amount): string {
        return "Cash payment: PHP " . number_format($amount, 2);
    }
}

// SECOND IMPLEMENTATION
class GCashPayment implements Payable {
    use PaymentReceiptTrait;

    public function pay(float $amount): string {
        return "GCash payment: PHP " . number_format($amount, 2);
    }
}

// THIRD IMPLEMENTATION
class BankTransfer implements Payable, Trackable {
    use PaymentReceiptTrait;

    public function pay(float $amount): string {
        return "Bank transfer: PHP " . number_format($amount, 2);
    }

    public function trackingInfo(): string {
        return "Bank transfer successfully tracked.";
    }
}

// CONSUMER CLASS: DEPENDENCY INJECTION
class Cashier {
    public function __construct(private Payable $method) {}

    public function checkout(float $amount): string {
        return $this->method->receiptPrefix() . ": "
            . $this->method->pay($amount);
    }
}

// UNRELATED CLASSES USING TRAITS
class Invoice {
    use FileLogger;
}

class Student {
    use EmailLogger;
}

// TRAIT CONFLICT RESOLUTION
class Report {
    use FileLogger, EmailLogger {
        FileLogger::log insteadof EmailLogger;
        EmailLogger::log as logByEmail;
    }
}