<?php
*NAME:KELVIN TWENEBOAH KODUA AYIMADU
*STUDENT ID:22489833
*Question 3:polymorphism
declare(strict_types=1);

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
        public function __construct(
                    private string $cardNumber
        ) {
        }

            public function getName(): string
                {
                            $lastFour = substr($this->cardNumber, -4);
                                    return "Card ending in {$lastFour}";
                }

                    public function getFee(float $amount): float
                        {
                                    return round($amount * 0.025, 2);
                        }
}

       
        
