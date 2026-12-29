<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 3:polymorphism
declare(strict_types=1);

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
        $fee = $method->getFee($amount);
            $total = $amount + $fee;

                return sprintf(
                            "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
                                    $amount,
                                            $method->getName(),
                                                    $fee,
                                                            $total
                );
}

echo "=== Question 3: Checkout Payment Methods ===" . PHP_EOL . PHP_EOL;

$payments = [
        new MobileMoney(Network::MTN, '0241234567'),
            new CardPayment('4532123456789012'),
                new CashPayment(),
                    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($payments as $payment) {
        echo checkout($payment, $amount) . PHP_EOL;
            $totalFees += $payment->getFee($amount);
}

echo PHP_EOL . "Total of all fees: GHS " . number_format($totalFees, 2) . PHP_EOL . PHP_EOL;

echo "--- Testing invalid MobileMoney number ---" . PHP_EOL;
try {
        $invalidMomo = new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
        echo "Rejected: " . $e->getMessage() . PHP_EOL;
}


                
