<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 3:polymorphism        

declare(strict_types=1);

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
        public function __construct(
                    private string $bankName
        ) {
        }

            public function getName(): string
                {
                            return "Bank Transfer ({$this->bankName})";
                }

                    public function getFee(float $amount): float
                        {
                                    return 3.50;
                        }
}

        
        
