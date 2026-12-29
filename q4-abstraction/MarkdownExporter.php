<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 4:abstraction
declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
        {
                return 'md';
                    }

                        protected function formatHeader(array $columns): string
                            {
                                    $heading = "# {$this->title}\n\n";
                                            $headerRow = '| ' . implode(' | ', $columns) . ' |';
                                                    $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

                                                            return $heading . $headerRow . "\n" . $separator;
                                                                }

                                                                    protected function formatRow(array $row): string
                                                                        {
                                                                                return '| ' . implode(' | ', array_values($row)) . ' |';
                                                                                    }

                                                                                        protected function formatFooter(int $count): string
                                                                                            {
                                                                                                    return "\n*" . parent::formatFooter($count) . "*";
                                                                                                        }
                                                                                                        }
                                                                                                        
