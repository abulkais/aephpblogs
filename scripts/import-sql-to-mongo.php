<?php
/**
 * Import ae_blog_db.sql → MongoDB Atlas (aeblogs)
 * Same table names & column names as MySQL.
 *
 * Usage:
 *   1. Start MySQL in XAMPP Control Panel
 *   2. php scripts/import-sql-to-mongo.php "C:/Users/User/Downloads/ae_blog_db.sql"
 */

declare(strict_types=1);

$sqlFile = $argv[1] ?? (__DIR__ . '/../data/ae_blog_db.sql');
if (!is_file($sqlFile)) {
    fwrite(STDERR, "SQL file not found: {$sqlFile}\n");
    exit(1);
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

use MongoDB\BSON\UTCDateTime;

$mysqlHost = getenv('MYSQL_HOST') ?: '127.0.0.1';
$mysqlUser = getenv('MYSQL_USER') ?: 'root';
$mysqlPass = getenv('MYSQL_PASS') ?: '';
$mysqlDb = 'ae_blog_db';

echo "=== MySQL → MongoDB import ===\n";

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

$db = db();
$tables = ['categories', 'body_images', 'posts', 'users'];

foreach ($tables as $table) {
    $col = $db->selectCollection($table);
    $col->deleteMany([]);
    echo "Importing collection: {$table}...\n";

    $res = $mysqli->query("SELECT * FROM `{$table}`");
    if (!$res) {
        echo "  Skip (table missing or error): {$mysqli->error}\n";
        continue;
    }

    $batch = [];
    $count = 0;
    while ($row = $res->fetch_assoc()) {
        $doc = [];
        foreach ($row as $key => $value) {
            if ($value === null) {
                $doc[$key] = null;
                continue;
            }
            // users: only email + password (as requested)
            if ($table === 'users') {
                if ($key === 'email' || $key === 'password') {
                    if ($key === 'password' && !str_starts_with((string) $value, '$2')) {
                        $doc[$key] = password_hash((string) $value, PASSWORD_DEFAULT);
                    } else {
                        $doc[$key] = $value;
                    }
                }
                continue;
            }
            if (in_array($key, ['created_at', 'createdDate', 'otp_expiry'], true) && $value !== '') {
                $doc[$key] = new UTCDateTime(strtotime((string) $value) * 1000);
            } elseif (in_array($key, ['id', 'category_id'], true)) {
                $doc[$key] = (int) $value;
            } else {
                $doc[$key] = $value;
            }
        }
        if ($table === 'users' && empty($doc)) {
            continue;
        }
        $batch[] = $doc;
        if (count($batch) >= 50) {
            $col->insertMany($batch);
            $count += count($batch);
            $batch = [];
        }
    }
    if ($batch) {
        $col->insertMany($batch);
        $count += count($batch);
    }
    echo "  → {$count} documents\n";
}

$mysqli->close();

echo "\nDone! Collections in MongoDB database \"" . MONGO_DB . "\":\n";
foreach ($db->listCollections() as $c) {
    $name = $c->getName();
    $n = $db->selectCollection($name)->countDocuments();
    echo "  - {$name}: {$n}\n";
}

echo "\nOpen: http://localhost/sisgainae/blogs/\n";
echo "Admin login uses users.email + users.password from your SQL (password was re-hashed for PHP).\n";
