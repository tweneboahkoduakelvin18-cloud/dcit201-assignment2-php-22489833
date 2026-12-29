<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 4:abstraction
declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

        public function __construct(
                protected string $title,
                        protected string $date
                            ) {
                                }

                                    abstract protected function formatHeader(array $columns): string;

                                        abstract protected function formatRow(array $row): string;

                                            protected function formatFooter(int $count): string
                                                {
                                                        return "Total records: {$count} | " . $this->stamp($this->date);
                                                            }

                                                                final public function export(array $rows): string
                                                                    {
                                                                            $output = [];

                                                                                    if (!empty($rows)) {
                                                                                                $columns = array_keys($rows[0]);
                                                                                                            $output[] = $this->formatHeader($columns);

                                                                                                                        foreach ($rows as $row) {
                                                                                                                                        $output[] = $this->formatRow($row);
                                                                                                                                                    }
                                                                                                                                                            }

                                                                                                                                                                    $output[] = $this->formatFooter(count($rows));

                                                                                                                                                                            return implode("\n", $output);
                                                                                                                                                                                }
                                                                                                                                                                                }
                                                                                                                                                                                
