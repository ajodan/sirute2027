<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\DatabaseBackup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDO;
use Throwable;

class BackupController extends Controller
{
    public function index()
    {
        $backups = DatabaseBackup::latest()->get()->map(function ($backup) {
            $fullPath = storage_path('app/public/' . $backup->file_path);
            $backup->file_exists = file_exists($fullPath);
            $backup->resolved_size = !empty($backup->file_size)
                ? (int) $backup->file_size
                : ($backup->file_exists ? (int) filesize($fullPath) : 0);
            return $backup;
        });

        $dbName = DB::connection()->getDatabaseName();
        $tableCount = 0;

        try {
            $driver = DB::connection()->getDriverName();
            if ($driver === 'mysql') {
                $tableCount = count(DB::select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"'));
            } elseif ($driver === 'sqlite') {
                $tableCount = count(DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"));
            }
        } catch (Throwable $e) {
            $tableCount = 0;
        }

        return view('superadmin.backup.index', compact('backups', 'dbName', 'tableCount'));
    }

    public function store()
    {
        @set_time_limit(0);

        $backupDir = storage_path('app/public/backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $driver = DB::connection()->getDriverName();
        $extension = $driver === 'sqlite' ? 'sqlite' : 'sql';
        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.' . $extension;
        $path = $backupDir . DIRECTORY_SEPARATOR . $filename;

        try {
            if ($driver === 'sqlite') {
                $dbPath = DB::connection()->getDatabaseName();
                if (!file_exists($dbPath) || !copy($dbPath, $path)) {
                    throw new \RuntimeException('Gagal menyalin file database SQLite.');
                }
            } elseif ($driver === 'mysql') {
                $this->dumpMysqlWithPdo($path);
            } else {
                throw new \RuntimeException("Driver database '{$driver}' belum didukung untuk backup otomatis.");
            }

            if (!file_exists($path) || filesize($path) === 0) {
                throw new \RuntimeException('File backup kosong atau gagal dibuat.');
            }

            $data = [
                'file_name' => $filename,
                'file_path' => 'backups/' . $filename,
            ];

            if (Schema::hasColumn('database_backups', 'file_size')) {
                $data['file_size'] = filesize($path);
            }

            DatabaseBackup::create($data);

            return back()->with('success', 'Backup database keseluruhan berhasil dibuat (' . $filename . ').');
        } catch (Throwable $e) {
            if (file_exists($path)) {
                @unlink($path);
            }

            return back()->with('error', 'Gagal membuat backup database: ' . $e->getMessage());
        }
    }

    public function download(DatabaseBackup $backup)
    {
        $path = storage_path('app/public/' . $backup->file_path);
        if (file_exists($path)) {
            return response()->download($path, $backup->file_name);
        }

        return back()->with('error', 'File backup tidak ditemukan di penyimpanan.');
    }

    public function destroy(DatabaseBackup $backup)
    {
        $path = storage_path('app/public/' . $backup->file_path);
        if (file_exists($path)) {
            @unlink($path);
        }
        $backup->delete();

        return back()->with('success', 'File backup berhasil dihapus.');
    }

    /**
     * Dump seluruh struktur tabel, data, view, dan trigger MySQL/MariaDB menggunakan PDO.
     */
    protected function dumpMysqlWithPdo(string $outputPath): void
    {
        $pdo = DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();

        $handle = fopen($outputPath, 'wb');
        if ($handle === false) {
            throw new \RuntimeException('Tidak dapat membuka file tujuan backup untuk ditulis.');
        }

        try {
            $header = "-- ============================================================\n"
                . "-- SiRuTe Full Database Backup\n"
                . "-- Database : `{$dbName}`\n"
                . "-- Generated: " . date('Y-m-d H:i:s') . "\n"
                . "-- ============================================================\n\n"
                . "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n"
                . "SET AUTOCOMMIT = 0;\n"
                . "START TRANSACTION;\n"
                . "SET time_zone = \"+00:00\";\n"
                . "SET NAMES utf8mb4;\n"
                . "SET FOREIGN_KEY_CHECKS = 0;\n\n";
            fwrite($handle, $header);

            // Ambil semua tabel dan view
            $tablesStmt = $pdo->query('SHOW FULL TABLES');
            $baseTables = [];
            $views = [];

            while ($row = $tablesStmt->fetch(PDO::FETCH_NUM)) {
                $tableName = $row[0];
                $tableType = strtoupper($row[1] ?? 'BASE TABLE');
                if ($tableType === 'VIEW') {
                    $views[] = $tableName;
                } else {
                    $baseTables[] = $tableName;
                }
            }

            // Dump struktur dan data setiap base table
            foreach ($baseTables as $table) {
                $escapedTable = str_replace('`', '``', $table);
                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "-- Struktur & data tabel `{$escapedTable}`\n");
                fwrite($handle, "-- --------------------------------------------------------\n\n");
                fwrite($handle, "DROP TABLE IF EXISTS `{$escapedTable}`;\n");

                $createStmt = $pdo->query("SHOW CREATE TABLE `{$escapedTable}`");
                $createRow = $createStmt->fetch(PDO::FETCH_ASSOC);
                $createSql = $createRow['Create Table'] ?? array_values($createRow)[1] ?? '';
                fwrite($handle, $createSql . ";\n\n");

                // Dump isi baris tabel secara bertahap (batch 100 baris per INSERT)
                $dataStmt = $pdo->query("SELECT * FROM `{$escapedTable}`");
                $columnCount = $dataStmt->columnCount();

                if ($columnCount > 0) {
                    $columns = [];
                    for ($i = 0; $i < $columnCount; $i++) {
                        $meta = $dataStmt->getColumnMeta($i);
                        $colName = str_replace('`', '``', $meta['name']);
                        $columns[] = "`{$colName}`";
                    }
                    $columnList = implode(', ', $columns);

                    $batch = [];
                    $batchSize = 100;

                    while ($row = $dataStmt->fetch(PDO::FETCH_NUM)) {
                        $values = [];
                        foreach ($row as $value) {
                            if ($value === null) {
                                $values[] = 'NULL';
                            } elseif (is_bool($value)) {
                                $values[] = $value ? '1' : '0';
                            } elseif (is_int($value) || is_float($value)) {
                                $values[] = (string) $value;
                            } else {
                                $values[] = $pdo->quote((string) $value);
                            }
                        }
                        $batch[] = '(' . implode(', ', $values) . ')';

                        if (count($batch) >= $batchSize) {
                            fwrite($handle, "INSERT INTO `{$escapedTable}` ({$columnList}) VALUES\n" . implode(",\n", $batch) . ";\n");
                            $batch = [];
                        }
                    }

                    if (!empty($batch)) {
                        fwrite($handle, "INSERT INTO `{$escapedTable}` ({$columnList}) VALUES\n" . implode(",\n", $batch) . ";\n");
                    }
                }

                fwrite($handle, "\n");
            }

            // Dump Views jika ada
            foreach ($views as $view) {
                $escapedView = str_replace('`', '``', $view);
                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "-- Struktur view `{$escapedView}`\n");
                fwrite($handle, "-- --------------------------------------------------------\n\n");
                fwrite($handle, "DROP VIEW IF EXISTS `{$escapedView}`;\n");

                $createViewStmt = $pdo->query("SHOW CREATE VIEW `{$escapedView}`");
                $createViewRow = $createViewStmt->fetch(PDO::FETCH_ASSOC);
                $createViewSql = $createViewRow['Create View'] ?? array_values($createViewRow)[1] ?? '';
                fwrite($handle, $createViewSql . ";\n\n");
            }

            // Dump Triggers jika ada
            $triggersStmt = $pdo->query('SHOW TRIGGERS');
            $triggers = $triggersStmt ? $triggersStmt->fetchAll(PDO::FETCH_ASSOC) : [];
            if (!empty($triggers)) {
                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "-- Triggers\n");
                fwrite($handle, "-- --------------------------------------------------------\n\n");
                foreach ($triggers as $trigger) {
                    $trigName = str_replace('`', '``', $trigger['Trigger']);
                    $trigTable = str_replace('`', '``', $trigger['Table']);
                    fwrite($handle, "DROP TRIGGER IF EXISTS `{$trigName}`;\n");
                    fwrite($handle, "DELIMITER ;;\n");
                    fwrite(
                        $handle,
                        "CREATE TRIGGER `{$trigName}` {$trigger['Timing']} {$trigger['Event']} ON `{$trigTable}` FOR EACH ROW {$trigger['Statement']};;\n"
                    );
                    fwrite($handle, "DELIMITER ;\n\n");
                }
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS = 1;\nCOMMIT;\n");
        } finally {
            fclose($handle);
        }
    }
}
