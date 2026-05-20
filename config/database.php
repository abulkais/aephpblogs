<?php
/**
 * MongoDB connection singleton
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

use MongoDB\Client;
use MongoDB\Database;

/**
 * @return Database
 */
function db(): Database
{
    static $database = null;

    if ($database !== null) {
        return $database;
    }

    if (!extension_loaded('mongodb')) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => 'MongoDB PHP extension (ext-mongodb) is not installed. Enable php_mongodb in php.ini.',
        ]);
        exit;
    }

    require_once APP_ROOT . '/vendor/autoload.php';

    $client = new Client(MONGO_URI, [
        'serverSelectionTimeoutMS' => 5000,
    ]);

    $database = $client->selectDatabase(MONGO_DB);
    return $database;
}
