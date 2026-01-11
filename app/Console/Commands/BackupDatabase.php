<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--path=}';
    protected $description = 'Backup database to storage';

    public function handle()
    {
        $this->info('Starting database backup...');
        
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "backup_absensi_{$timestamp}.sql";
        
        $backupPath = $this->option('path') ?: storage_path('app/backups');
        
        if (!file_exists($backupPath)) {
            mkdir($backupPath, 0755, true);
        }
        
        $fullPath = $backupPath . '/' . $filename;
        
        $command = "mysqldump --user={$username} --password={$password} --host={$host} {$database} > {$fullPath}";
        
        $result = null;
        $output = null;
        exec($command, $output, $result);
        
        if ($result === 0) {
            $this->info("Database backup created successfully: {$filename}");
            $this->info("Location: {$fullPath}");
            
            // Keep only last 5 backups
            $this->cleanOldBackups($backupPath);
        } else {
            $this->error('Database backup failed!');
        }
        
        return $result;
    }
    
    private function cleanOldBackups($path)
    {
        $files = glob($path . '/backup_absensi_*.sql');
        
        if (count($files) > 5) {
            // Sort by modification time
            usort($files, function($a, $b) {
                return filemtime($a) - filemtime($b);
            });
            
            // Remove oldest files
            $filesToDelete = array_slice($files, 0, count($files) - 5);
            
            foreach ($filesToDelete as $file) {
                unlink($file);
                $this->info("Deleted old backup: " . basename($file));
            }
        }
    }
}