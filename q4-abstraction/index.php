<?php
#NAME:KELVIN TWENEBOAH KODUA AYIMADU
#STUDENT ID:22489833
#Question 4:abstraction
declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

        if (!is_dir($outputDir)) {
                mkdir($outputDir, 0777, true);
                    }

                        $filePath = "{$outputDir}/{$basename}.{$e->getFileExtension()}";
                            file_put_contents($filePath, $e->export($rows));

                                return $filePath;
                                }

                                echo "=== Question 4: Report Exporters ===" . PHP_EOL . PHP_EOL;

                                $rows = [
                                    ['Student' => 'Ama Osei', 'Course' => 'DCIT 201', 'Score' => 88],
                                        ['Student' => 'Kofi Boateng', 'Course' => 'DCIT 201', 'Score' => 74],
                                            ['Student' => 'Esi Mensah', 'Course' => 'DCIT 201', 'Score' => 91],
                                            ];

                                            $csvExporter = new CsvExporter('Lab Scores Report', '2026-12-28');
                                            $mdExporter = new MarkdownExporter('Lab Scores Report', '2026-12-28');

                                            echo "--- CSV Export ---" . PHP_EOL;
                                            echo $csvExporter->export($rows) . PHP_EOL;
                                            $csvPath = saveReport($csvExporter, $rows, 'lab_scores');
                                            echo "Saved CSV to: {$csvPath}" . PHP_EOL . PHP_EOL;

                                            echo "--- Markdown Export ---" . PHP_EOL;
                                            echo $mdExporter->export($rows) . PHP_EOL;
                                            $mdPath = saveReport($mdExporter, $rows, 'lab_scores');
                                            echo "Saved Markdown to: {$mdPath}" . PHP_EOL . PHP_EOL;

                                            echo "--- Abstract Class Instantiation Test ---" . PHP_EOL;
                                            try {
                                                $exporter = new ReportExporter('Test', '2026-12-28');
                                                } catch (Error $e) {
                                                    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . PHP_EOL;
                                                    }
                                                    
