<?php
*NAME:KELVIN TWENEBOAH KODUA AYIMADU
*STUDENT ID:22489833
*Question 3:polymorphism
declare(strict_types=1);

interface PaymentMethod
{
        public function getName(): string;

            public function getFee(float $amount): float;
}

