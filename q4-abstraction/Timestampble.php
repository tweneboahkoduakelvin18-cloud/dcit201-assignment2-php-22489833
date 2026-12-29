<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 4:abstraction
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
        {
                return "Generated on {$date}";
                    }
                    }
                    
