<?php
*NAME:KELVIN TWENEBOAH KODUA AYIMADU
*STUDENT ID:22489833
*Question 3:polymorphism
declare(strict_types=1);

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
        public function getName(): string
            {
                        return "Cash";
            }

                public function getFee(float $amount): float
                    {
                                return 0.0;
                    }
}


            
