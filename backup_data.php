<?php
$page_title = 'Backup Database';
require_once('includes/load.php');
page_require_level(1); // only admin

// --------------------- BACKUP LOGIC - MUST BE BEFORE HTML OUTPUT ----------------------------
if (isset($_POST['backup_now'])) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "inventory_system";

    $backup_dir = __DIR__ . "/db_backups/";
    if (!file_exists($backup_dir))
        mkdir($backup_dir, 0777, true);

    $date = date("Y-m-d_H-i-s");
    $backup_file = $backup_dir . "{$dbname}_{$date}.sql";

    $mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";

    $command = "\"$mysqldump\" --user=$user --password=$pass --host=$host $dbname > \"$backup_file\"";

    system($command, $output);

    if ($output === 0) {
        $session->msg("s", "Backup created successfully.");
    } else {
        $session->msg("d", "Backup failed!");
    }

    // Redirect to prevent resubmission on page reload
    redirect('backup_data.php', false);
}

include_once('layouts/header.php');
?>

<div class="panel panel-default">
    <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-hdd"></span> Database Backup</strong>
    </div>

    <div class="panel-body">
        <p>Click the button below to create a full database backup.</p>

        <form method="post" action="backup_data.php">
            <button type="submit" name="backup_now" class="btn btn-success">
                <span class="glyphicon glyphicon-save"></span> Backup Now
            </button>
        </form>

        <hr>

        <h4>Existing Backups</h4>
        <ul>
            <?php
            $backup_dir = __DIR__ . "/db_backups/";
            if (!file_exists($backup_dir))
                mkdir($backup_dir, 0777, true);

            $backups = glob("db_backups/*.sql");
            if (empty($backups)) {
                echo "<li>No backups found.</li>";
            } else {
                // Sort by modification time, newest first
                usort($backups, function($a, $b) {
                    return filemtime($b) - filemtime($a);
                });
                
                foreach ($backups as $file) {
                    $file_size = filesize($file);
                    $file_size_formatted = $file_size > 1024 * 1024 
                        ? number_format($file_size / (1024 * 1024), 2) . " MB"
                        : number_format($file_size / 1024, 2) . " KB";
                    $file_date = date("Y-m-d H:i:s", filemtime($file));
                    echo "<li><a href='$file' download>" . basename($file) . "</a> <small>(" . $file_size_formatted . " - " . $file_date . ")</small></li>";
                }
            }
            ?>
        </ul>
    </div>
</div>

<?php
include_once('layouts/footer.php');
?>