<?php
// Database settings
$host = "localhost";
$user = "root";              
$pass = "";                   
$dbname = "inventory_system";     

// Backup folder
$backup_dir = __DIR__ . "/db_backups/";

// Create folder if it does not exist
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0777, true);
}

// Backup file name
$date = date("Y-m-d_H-i-s");
$backup_file = $backup_dir . "{$dbname}_{$date}.sql";

// Path to mysqldump in XAMPP
$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";

// Command to generate backup
$command = "\"$mysqldump\" --user=$user --password=$pass --host=$host $dbname > \"$backup_file\"";

// Execute command
system($command, $output);

if ($output === 0) {
    echo "Backup created: $backup_file";
} else {
    echo "Backup failed!";
}
