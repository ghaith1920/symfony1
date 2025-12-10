<?php

namespace App\Command;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:read-database',
    description: 'Read and display all database tables and their data',
)]
class ReadDatabaseCommand extends Command
{
    public function __construct(
        private Connection $connection
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        try {
            // Get all tables
            $tables = $this->connection->createSchemaManager()->listTableNames();
            
            if (empty($tables)) {
                $io->warning('No tables found in the database.');
                return Command::SUCCESS;
            }

            $io->title('Database Contents');

            foreach ($tables as $table) {
                $io->section("Table: {$table}");
                
                // Get table columns
                $columns = $this->connection->createSchemaManager()->listTableColumns($table);
                $columnNames = array_map(fn($col) => $col->getName(), $columns);
                
                // Get all data from table
                $data = $this->connection->fetchAllAssociative("SELECT * FROM `{$table}`");
                
                if (empty($data)) {
                    $io->text('  (empty)');
                    $io->newLine();
                    continue;
                }

                // Display column headers
                $headers = $columnNames;
                $rows = [];
                
                foreach ($data as $row) {
                    $formattedRow = [];
                    foreach ($columnNames as $col) {
                        $value = $row[$col] ?? null;
                        if ($value === null) {
                            $formattedRow[] = 'NULL';
                        } elseif (is_string($value) && strlen($value) > 50) {
                            $formattedRow[] = substr($value, 0, 47) . '...';
                        } else {
                            $formattedRow[] = $value;
                        }
                    }
                    $rows[] = $formattedRow;
                }
                
                $io->table($headers, $rows);
                $io->text("Total rows: " . count($data));
                $io->newLine();
            }

            $io->success('Database read completed!');
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error('Error reading database: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

