<?php
/**
 * Import ae_blog_db.sql into MySQL (ae_blog_db)
 * Same table names & column names as MySQL.
 *
 * Usage:
 *   1. Start MySQL in XAMPP Control Panel
 *   2. php scripts/import-sql-to-mongo.php "C:/Users/User/Downloads/ae_blog_db.sql"
 *      (filename is legacy; script now imports only to MySQL)
 */

declare(strict_types=1);

$sqlFile = $argv[1] ?? (__DIR__ . '/../data/ae_blog_db.sql');
if (!is_file($sqlFile)) {
    fwrite(STDERR, "SQL file not found: {$sqlFile}\n");
    exit(1);
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$mysqlHost = getenv('MYSQL_HOST') ?: '127.0.0.1';
$mysqlUser = getenv('MYSQL_USER') ?: 'root';
$mysqlPass = getenv('MYSQL_PASS') ?: '';
$mysqlDb = 'ae_blog_db';

echo "=== Import ae_blog_db.sql into MySQL ===\n";

// Connect MySQL
$mysqli = @new mysqli($mysqlHost, $mysqlUser, $mysqlPass);
if ($mysqli->connect_errno) {
    fwrite(STDERR, "Cannot connect to MySQL ({$mysqli->connect_error}).\n");
    fwrite(STDERR, "Start MySQL in XAMPP, then run this script again.\n");
    exit(1);
}

echo "Connected to MySQL.\n";

// Create DB and import SQL
$mysqli->query("DROP DATABASE IF EXISTS `{$mysqlDb}`");
$mysqli->query("CREATE DATABASE `{$mysqlDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db($mysqlDb);

$importFile = $sqlFile;
if (str_contains(file_get_contents($sqlFile, false, null, 0, 500000) ?: '', 'utf8mb4_0900_ai_ci')) {
    $importFile = sys_get_temp_dir() . '/ae_blog_db_fixed.sql';
    $in = fopen($sqlFile, 'rb');
    $out = fopen($importFile, 'wb');
    while (!feof($in)) {
        fwrite($out, str_replace('utf8mb4_0900_ai_ci', 'utf8mb4_unicode_ci', fread($in, 1024 * 1024)));
    }
    fclose($in);
    fclose($out);
    echo "Adjusted collation for MariaDB/XAMPP.\n";
}

$mysqlBin = 'C:/xampp/mysql/bin/mysql.exe';
if (is_file($mysqlBin)) {
    $passArg = $mysqlPass !== '' ? '-p' . escapeshellarg($mysqlPass) : '';
    $cmd = escapeshellarg($mysqlBin) . ' -h ' . escapeshellarg($mysqlHost) . ' -u ' . escapeshellarg($mysqlUser)
        . " {$passArg} " . escapeshellarg($mysqlDb) . ' < ' . escapeshellarg($importFile);
    echo "Importing SQL dump (may take a few minutes)...\n";
    exec($cmd . ' 2>&1', $out, $code);
    if ($code !== 0) {
        fwrite(STDERR, "mysql import failed:\n" . implode("\n", $out) . "\n");
        exit(1);
    }
} else {
    fwrite(STDERR, "mysql.exe not found. Import SQL manually in phpMyAdmin, then re-run.\n");
    exit(1);
}

echo "SQL imported to MySQL.\n";
$mysqli->close();

echo "\nDone! MySQL database imported: {$mysqlDb}\n";
echo "Open: http://localhost/sisgainae/blogs/\n";
