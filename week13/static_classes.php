<?php

// STATIC UTILITY CLASS
final class Utility {

    private function __construct() {}

    // STATIC METHOD 1: Format money
    public static function formatMoney(float $amount): string {
        return "PHP " . number_format($amount, 2);
    }

    // STATIC METHOD 2: Validate email
    public static function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // STATIC METHOD 3: Calculate discount
    public static function calculateDiscount(
        float $price,
        float $discount
    ): float {
        return $price - ($price * $discount / 100);
    }
}

// STUDENT CLASS WITH PRIVATE CONSTRUCTOR
class Student {

    private function __construct(
        private string $name,
        private int $year
    ) {}

    // FACTORY METHOD 1
    public static function fromArray(array $data): self {
        if (!isset($data['name'], $data['year'])) {
            throw new InvalidArgumentException("Incomplete student data.");
        }

        return new self(
            trim($data['name']),
            (int) $data['year']
        );
    }

    // FACTORY METHOD 2
    public static function freshman(string $name): self {
        return new self($name, 1);
    }

    public function describe(): string {
        return $this->name . " - Year " . $this->year;
    }
}

// CLASS 1: INVOICE
class Invoice {

    private float $total;

    public function __construct(float $total) {
        $this->total = $total;
    }

    public function receipt(): string {
        return Utility::formatMoney($this->total);
    }
}

// CLASS 2: PRODUCT
class Product {

    private string $name;
    private float $price;

    public function __construct(string $name, float $price) {
        $this->name = $name;
        $this->price = $price;
    }

    public function discountedPrice(float $discount): string {
        $newPrice = Utility::calculateDiscount(
            $this->price,
            $discount
        );

        return $this->name . ": "
            . Utility::formatMoney($newPrice);
    }
}

/*
ERROR DEMONSTRATION 1:

Using $this inside a static method is incorrect.

public static function showName() {
    echo $this->name;
}

ERROR DEMONSTRATION 2:

Calling an instance method statically is incorrect.

Student::describe();
*/

?>
