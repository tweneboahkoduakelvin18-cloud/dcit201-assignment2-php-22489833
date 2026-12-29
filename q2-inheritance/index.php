<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 2:inheritance
declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== Question 2: Campus Shop Products ===" . PHP_EOL . PHP_EOL;

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Peak Milk Tin', 18.50, 'FD-002', '2026-11-15');
$fan = new ElectronicItem('Binatone Standing Fan', 450.00, 'EL-001', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 5200.00, 'SP-001', 24, 256);

echo "--- Product Summaries ---" . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $fan->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL . PHP_EOL;

echo "--- Expiry Check (Today: {$today}) ---" . PHP_EOL;
echo "Jasmine Rice expired? " . ($rice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo "Peak Milk expired? " . ($milk->isExpired($today) ? 'Yes' : 'No') . PHP_EOL . PHP_EOL;

echo "--- Applying 10% discount to smartphone ---" . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL . PHP_EOL;

echo "--- Inheritance Checks ---" . PHP_EOL;
echo "Is \$phone an instance of Product? " . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo "Parent class of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent class of ElectronicItem: " . get_parent_class(ElectronicItem::class) . PHP_EOL;
