<?php
declare(strict_types=1);

class EnrollmentSlip
{
  
    private static int $counter = 0;

  
    private static string $prefix = 'OCC';

  
    private static int $year = 2026;

    private string $id;

    public function __construct(
        private string $studentName,
        private string $course
    ) {
       
        self::$counter++;
        $this->id = sprintf('%s-%d-%04d', self::$prefix, self::$year, self::$counter);
    }

    public static function configure(string $prefix, int $year): void
    {
        $prefix = strtoupper(trim($prefix));
        if ($prefix === '') {
            throw new InvalidArgumentException('Prefix must not be empty.');
        }
        if ($year < 2000 || $year > 2100) {
            throw new InvalidArgumentException('Year must be between 2000 and 2100.');
        }
        self::$prefix = $prefix;
        self::$year   = $year;
    }

    /** Read-only access to the shared counter. */
    public static function totalIssued(): int
    {
        return self::$counter;
    }

    /** Read-only access to the shared configuration. */
    public static function config(): string
    {
        return sprintf('prefix=%s, year=%d', self::$prefix, self::$year);
    }

    // ----- Instance getters: each object's own values -----

    public function id(): string          { return $this->id; }
    public function studentName(): string { return $this->studentName; }
    public function course(): string      { return $this->course; }
}

// =====================================================================
// DEMONSTRATION
// =====================================================================

function line(string $text = ''): void
{
    echo $text . "<br>";
}

line('=== 1. Shared configuration (set once for the whole class) ===');
EnrollmentSlip::configure('occ', 2026);
line('Config: ' . EnrollmentSlip::config());
line('Issued before creating objects: ' . EnrollmentSlip::totalIssued());
line();

// At least four objects
$slips = [
    new EnrollmentSlip('Ana Reyes',    'IT 105'),
    new EnrollmentSlip('Ben Santos',   'IT 104'),
    new EnrollmentSlip('Carla Dizon',  'IT 105'),
    new EnrollmentSlip('Dan Villanueva', 'IT 103'),
    new EnrollmentSlip('Ella Cruz',    'IT 104'),
];

line('=== 2. Each object\'s own values beside the shared totals ===');
$format = '| %-14s | %-16s | %-11s | %-13s | %-24s |';
$rule   = '+' . str_repeat('-', 16) . '+' . str_repeat('-', 18) . '+' . str_repeat('-', 13)
        . '+' . str_repeat('-', 15) . '+' . str_repeat('-', 26) . '+';
line($rule);
line(sprintf($format, 'OWN: id', 'OWN: student', 'OWN: course', 'SHARED: total', 'SHARED: config'));
line($rule);
foreach ($slips as $slip) {
    // The OWN columns differ per object; the SHARED columns are identical on
    // every row because they come from the one copy that belongs to the class.
    line(sprintf(
        $format,
        $slip->id(),
        $slip->studentName(),
        $slip->course(),
        (string) EnrollmentSlip::totalIssued(),
        EnrollmentSlip::config()
    ));
}
line($rule);
line();

line('=== 3. Static value survives after its objects are unset ===');
line('Issued before unset : ' . EnrollmentSlip::totalIssued());
unset($slips);                       // destroys every object
$slip = null;                        // release the loop variable's last reference
line('Objects now released.');
line('Issued after unset  : ' . EnrollmentSlip::totalIssued() . '   <- still there: it belongs to the class');
line();

line('=== 4. The shared counter continues from where it left off ===');
$next = new EnrollmentSlip('Faye Ramos', 'IT 105');
line('New object id       : ' . $next->id() . '   <- numbering continued, not restarted');
line('Issued now          : ' . EnrollmentSlip::totalIssued());
line();

line('=== 5. Proof that private blocks outside access ===');
try {
    // Reading a private static property from outside throws an Error:
    echo EnrollmentSlip::$counter;
} catch (Error $e) {
    line('Blocked: ' . $e->getMessage());
}
?>