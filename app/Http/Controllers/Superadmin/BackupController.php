<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DatabaseBackup;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $backups = DatabaseBackup::latest()->get();
        return view('superadmin.backup.index', compact('backups'));
    }

    public function store()
    {
        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
        $path = storage_path('app/public/backups/' . $filename);
        
        // Buat folder jika belum ada
        if (!file_exists(storage_path('app/public/backups'))) {
            mkdir(storage_path('app/public/backups'), 0777, true);
        }

        $dbHost = env('DB_HOST', '127.0.0.1');
        $dbPort = env('DB_PORT', '3306');
        $dbUser = env('DB_USERNAME', 'root');
        $dbPass = env('DB_PASSWORD', '');
        $dbName = env('DB_DATABASE', 'manage_rt');

        // Command for mysqldump
        $passwordOption = $dbPass ? "-p\"$dbPass\"" : "";
        $command = "mysqldump -h $dbHost -P $dbPort -u $dbUser $passwordOption $dbName > \"$path\"";

        exec($command, $output, $returnVar);

        if ($returnVar === 0 && file_exists($path)) {
            DatabaseBackup::create([
                'file_name' => $filename,
                'file_path' => 'backups/' . $filename,
                'file_size' => filesize($path)
            ]);
            return back()->with('success', 'Backup database berhasil dibuat.');
        } else {
            return back()->with('error', 'Gagal membuat backup. Pastikan mysqldump tersedia di PATH.');
        }
    }

    public function download(DatabaseBackup $backup)
    {
        $path = storage_path('app/public/' . $backup->file_path);
        if (file_exists($path)) {
            return response()->download($path);
        }
        return back()->with('error', 'File backup tidak ditemukan.');
    }

    public function destroy(DatabaseBackup $backup)
    {
        $path = storage_path('app/public/' . $backup->file_path);
        if (file_exists($path)) {
            unlink($path);
        }
        $backup->delete();
        return back()->with('success', 'File backup berhasil dihapus.');
    }
}
