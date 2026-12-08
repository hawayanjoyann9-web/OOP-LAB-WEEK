<?php

// ABSTRACT BASE CLASS
abstract class LibraryItem {

    // CLASS CONSTANTS
    const MAX_BORROW_DAYS  = 14;
    const MIN_BORROW_DAYS  = 1;
    const SHORT_LOAN_DAYS  = 3;
    const STATUS_AVAILABLE = "Available";

    // PROPERTIES
    protected string $title;
    protected string $code;

    // CONSTRUCTOR
    public function __construct(string $title, string $code) {
        $this->title = $title;
        $this->code = $code;
    }

    // ABSTRACT METHODS
    abstract public function loanDays(): int;
    abstract public function typeLabel(): string;

    // CONCRETE METHOD (uses constants in logic)
    public function dueDate(): string {
        $days = max(self::MIN_BORROW_DAYS,
                    min($this->loanDays(), self::MAX_BORROW_DAYS));

        return date("Y-m-d", strtotime("+" . $days . " days"));
    }

    // CONCRETE METHOD
    public function label(): string {
        return $this->typeLabel() . ": " .
               $this->title . " (" . $this->code . ")";
    }
}

// CHILD CLASS 1
class Book extends LibraryItem {

    public function loanDays(): int {
        return self::MAX_BORROW_DAYS;
    }

    public function typeLabel(): string {
        return "Book";
    }
}

// CHILD CLASS 2
class Periodical extends LibraryItem {

    public function loanDays(): int {
        return self::SHORT_LOAN_DAYS;
    }

    public function typeLabel(): string {
        return "Periodical";
    }
}

// CREATE OBJECTS AND STORE IN ARRAY
$items = [
    new Book("PHP Objects", "B-001"),
    new Periodical("IT Digest", "P-014")
];

// LOOP USING BASE-CLASS METHODS ONLY
foreach ($items as $item) {
    echo $item->label() . "<br>";
    echo "Loan Days: " . $item->loanDays() . "<br>";
    echo "Due Date: " . $item->dueDate() . "<br>";
    echo "Status: " . LibraryItem::STATUS_AVAILABLE . "<br><br>";
}

// ERROR DEMONSTRATIONS (COMMENTED OUT)

// Error 1: Cannot instantiate an abstract class.
// $item = new LibraryItem("Sample", "L-001");

// Error 2: Child class must implement all abstract methods.
// class Magazine extends LibraryItem {
//     public function loanDays(): int {
//         return 5;
//     }
//     // Missing typeLabel() method.
// }

?>

