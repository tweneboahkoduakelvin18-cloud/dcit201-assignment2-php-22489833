<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 4:abstraction
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

        public function getFileExtension(): string;
        }
        
