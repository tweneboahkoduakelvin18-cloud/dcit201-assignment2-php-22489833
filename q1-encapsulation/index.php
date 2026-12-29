<?php
*NAME:KELVIN TWENEBOAH KODUA AYIMADU
*STUDENT ID:22489833
*Question 1:encapsulation
declare(strict_types=1);

require_once 'StudentRecord.php';

echo "=== Question 1: StudentRecord Tests ===" . PHP_EOL . PHP_EOL;

$student = new StudentRecord('10987654', '  Kwame Mensah  ');
echo "Created record for: {$student->getName()} (ID: {$student->studentId})" . PHP_EOL . PHP_EOL;

echo "--- Adding valid scores ---" . PHP_EOL;
echo "DCIT 201 (84.5): " . ($student->addScore('DCIT 201', 84.5) ? 'added' : 'rejected') . PHP_EOL;
echo "DCIT 203 (72.0): " . ($student->addScore('DCIT 203', 72.0) ? 'added' : 'rejected') . PHP_EOL;
echo "DCIT 205 (66.0): " . ($student->addScore('DCIT 205', 66.0) ? 'added' : 'rejected') . PHP_EOL . PHP_EOL;

echo "--- Testing rejected scores ---" . PHP_EOL;
echo "Score above 100 (DCIT 207, 105.0): " . ($student->addScore('DCIT 207', 105.0) ? 'added' : 'rejected') . PHP_EOL;
echo "Duplicate course (DCIT 201, 90.0): " . ($student->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . PHP_EOL;
echo "Badly formatted code (dcit201, 75.0): " . ($student->addScore('dcit201', 75.0) ? 'added' : 'rejected') . PHP_EOL . PHP_EOL;

echo "--- Results ---" . PHP_EOL;
echo "Course count: " . $student->getCourseCount() . PHP_EOL;
echo "Average score: " . $student->getAverage() . PHP_EOL;
echo "Grade for DCIT 201: " . $student->getGrade('DCIT 201') . PHP_EOL;
echo "Grade for DCIT 203: " . $student->getGrade('DCIT 203') . PHP_EOL;
echo "Grade for DCIT 205: " . $student->getGrade('DCIT 205') . PHP_EOL;
echo "Grade for DCIT 999 (not added): " . $student->getGrade('DCIT 999') . PHP_EOL . PHP_EOL;

echo "--- Encapsulation & Error Handling ---" . PHP_EOL;

try {
        $student->setName('   ');
} catch (InvalidArgumentException $e) {
        echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

try {
        $scores = $student->scores;
} catch (Error $e) {
        echo "Cannot access \$scores directly: " . $e->getMessage() . PHP_EOL;
}

try {
        $student->studentId = '11112222';
} catch (Error $e) {
        echo "Cannot modify \$studentId: " . $e->getMessage() . PHP_EOL;
}

