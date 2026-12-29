<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 4:abstraction
declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
        {
                return 'csv';
                    }

                        protected function formatHeader(array $columns): string
                            {
                                    return implode(',', $columns);
                                        }

                                            protected function formatRow(array $row): string
                                                {
                                                        return implode(',', array_values($row));
                                                            }
                                                            }
                                                            
