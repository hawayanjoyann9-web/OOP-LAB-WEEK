<?php
// =============================================
// 1. MANUAL ITERATOR CLASS
// =============================================

class StudentCollection implements Iterator
{
    private array $students = [];
    private int $position = 0;

    // Add student with validation
    public function add(array $student): void
    {
        if (
            !isset($student["name"], $student["grade"]) ||
            !is_string($student["name"]) ||
            !is_numeric($student["grade"]) ||
            trim($student["name"]) === ""
        ) {
            return;
        }

        $student["name"] = trim($student["name"]);
        $this->students[] = $student;
    }

    // Get current value
    public function current(): mixed
    {
        return $this->students[$this->position];
    }

    // Get current key
    public function key(): mixed
    {
        return $this->position;
    }

    // Move to next item
    public function next(): void
    {
        $this->position++;
    }

    // Return to beginning
    public function rewind(): void
    {
        $this->position = 0;
    }

    // Check if item exists
    public function valid(): bool
    {
        return isset($this->students[$this->position]);
    }

    // Generator: Show passing students only
    public function passingStudents(): Generator
    {
        foreach ($this->students as $student) {
            if ($student["grade"] >= 75) {
                yield $student;
            }
        }
    }
}


// =============================================
// 2. ITERATORAGGREGATE CLASS
// =============================================

class SimpleStudentCollection implements IteratorAggregate
{
    private array $students = [];

    // Add student with validation
    public function add(string $name): void
    {
        $name = trim($name);

        if ($name !== "") {
            $this->students[] = $name;
        }
    }

    // Return ArrayIterator
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->students);
    }
}

// Difference:
// Iterator requires five methods.
// IteratorAggregate only requires getIterator().


// =============================================
// 3. CSV READER GENERATOR
// =============================================

class CsvReader
{
    public function __construct(private string $path)
    {
    }

    public function rows(): Generator
    {
        $handle = fopen($this->path, "r");

        if ($handle === false) {
            throw new RuntimeException("Cannot open CSV file.");
        }

        try {
            $headers = fgetcsv($handle);

            if ($headers === false) {
                return;
            }

            while (($row = fgetcsv($handle)) !== false) {
                if (count($headers) === count($row)) {
                    yield array_combine($headers, $row);
                }
            }
        } finally {
            fclose($handle);
        }
    }
}


// =============================================
// 4. ITERABLE TYPE-HINT FUNCTION
// =============================================

function displayStudents(iterable $students): void
{
    foreach ($students as $student) {
        if (is_array($student)) {
            echo $student["name"] . "<br>";
        } else {
            echo $student . "<br>";
        }
    }
}


// =============================================
// 5. MANUAL ITERATOR TEST
// =============================================

echo "===== MANUAL ITERATOR =====" . "<br>";

$collection = new StudentCollection();

$collection->add(["name" => "Ana", "grade" => 90]);
$collection->add(["name" => "Maria", "grade" => 85]);
$collection->add(["name" => "John", "grade" => 70]);

foreach ($collection as $student) {
    echo $student["name"] . " - " . $student["grade"] . "<br>";
}


// =============================================
// 6. ITERATORAGGREGATE TEST
// =============================================

echo "<br>" . "===== ITERATORAGGREGATE =====" . "<br>";

$simpleCollection = new SimpleStudentCollection();

$simpleCollection->add("Peter");
$simpleCollection->add("Sarah");
$simpleCollection->add("James");

foreach ($simpleCollection as $student) {
    echo $student . "<br>";
}


// =============================================
// 7. GENERATOR TEST
// =============================================

echo "<br>" . "===== PASSING STUDENTS =====" . "<br>";

foreach ($collection->passingStudents() as $student) {
    echo $student["name"] . " - " . $student["grade"] . "<br>";
}


// =============================================
// 8. ITERABLE TYPE-HINT TEST
// =============================================

echo "<br>" . "===== ITERABLE TYPE HINT =====" . "<br>";

// Using an array
echo "Array:" . "<br>";

$names = ["Ana", "Maria", "John"];

displayStudents($names);

// Using an object
echo "Object:" . "<br>";

displayStudents($simpleCollection);

// Using manual Iterator object
echo "Manual Iterator Object:" . "<br>";

displayStudents($collection);


// =============================================
// 9. DEBUGGING TRACE
// =============================================

echo "<br>" . "===== DEBUGGING TRACE =====" . "<br>";

class DebugIterator implements Iterator
{
    private int $position = 0;

    public function __construct(private array $items)
    {
    }

    public function current(): mixed
    {
        echo "current() called" . "<br>";
        return $this->items[$this->position];
    }

    public function key(): mixed
    {
        echo "key() called" . "<br>";
        return $this->position;
    }

    public function next(): void
    {
        echo "next() called" . "<br>";
        $this->position++;
    }

    public function rewind(): void
    {
        echo "rewind() called" . "<br>";
        $this->position = 0;
    }

    public function valid(): bool
    {
        echo "valid() called" . PHP_EOL;
        return isset($this->items[$this->position]);
    }
}

$debug = new DebugIterator(["Ana", "Maria"]);

foreach ($debug as $key => $value) {
    echo "Student: " . $value . "<br>";
}

/*
DEBUGGING OUTPUT:

rewind() called
valid() called
current() called
key() called
Student: Ana
next() called
valid() called
current() called
key() called
Student: Maria
next() called
valid() called
*/


// =============================================
// 10. EDGE CASE TESTING
// =============================================

echo "<br><br>" . "===== EDGE CASE TESTING =====" . "<br>";

// Test 1: Empty collection
echo "Test 1: Empty Collection" . "<br>";

$empty = new StudentCollection();

if (iterator_count($empty) === 0) {
    echo "Empty collection works!" . "<br>";
}

// Test 2: One element
echo "<br>" . "Test 2: One Element" . "<br>";

$one = new StudentCollection();

$one->add(["name" => "Allison", "grade" => 95]);

foreach ($one as $student) {
    echo $student["name"] . " - " . $student["grade"] . "<br>";
}

// Test 3: Break early
echo "<br>" . "Test 3: Break Early" . "<br>";

foreach ($collection as $student) {
    echo $student["name"] . "<br>";
    break;
}

echo "Loop stopped successfully!" . "<br>";


// =============================================
// 11. CSV FILE READER TEST
// =============================================

echo "<br>" . "===== CSV FILE READER =====" . "<br>";

try {
    $reader = new CsvReader("students.csv");

    foreach ($reader->rows() as $row) {
        echo $row["name"] . " - " . $row["grade"] . "<br>";
    }

} catch (RuntimeException $e) {
    echo $e->getMessage() . "<br>";
}

?>