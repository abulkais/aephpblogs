<?php
/**
 * MySQL connection + lightweight collection wrapper.
 *
 * Existing code calls:
 *   db()->selectCollection(COL_POSTS)->find(...), findOne(...), insertOne(...), updateOne(...), deleteOne(...)
 *
 * This file keeps the same calling style on top of MySQL tables/columns.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

final class MysqlDatabase
{
    public function __construct(private PDO $pdo)
    {
    }

    public function selectCollection(string $table): MysqlCollection
    {
        return new MysqlCollection($this->pdo, $table);
    }
}

final class MysqlUpdateResult
{
    public function __construct(private int $matchedCount)
    {
    }

    public function getMatchedCount(): int
    {
        return $this->matchedCount;
    }
}

final class MysqlDeleteResult
{
    public function __construct(private int $deletedCount)
    {
    }

    public function getDeletedCount(): int
    {
        return $this->deletedCount;
    }
}

final class MysqlCollection
{
    public function __construct(private PDO $pdo, private string $table)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function find(array $filter = [], array $options = []): array
    {
        $params = [];
        $whereSql = $this->compileWhere($filter, $params);
        $orderSql = $this->compileSort($options['sort'] ?? null);
        $sql = "SELECT * FROM `{$this->table}` WHERE {$whereSql}{$orderSql}";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        return array_map([$this, 'maybeAddMongoLikeId'], $rows);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findOne(array $filter = [], array $options = []): ?array
    {
        $params = [];
        $whereSql = $this->compileWhere($filter, $params);
        $orderSql = $this->compileSort($options['sort'] ?? null);

        $projection = $options['projection'] ?? null;
        $select = '*';
        if (is_array($projection) && $projection !== []) {
            $cols = [];
            foreach ($projection as $k => $v) {
                if ($v) {
                    $col = $this->normalizeColumnName((string) $k);
                    $cols[] = "`{$col}`";
                }
            }
            if ($cols !== []) {
                $select = implode(', ', $cols);
            }
        }

        $sql = "SELECT {$select} FROM `{$this->table}` WHERE {$whereSql}{$orderSql} LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return $this->maybeAddMongoLikeId($row);
    }

    public function insertOne(array $document): void
    {
        if ($document === []) {
            return;
        }

        $cols = [];
        $marks = [];
        $params = [];

        foreach ($document as $k => $v) {
            $col = $this->normalizeColumnName((string) $k);
            $cols[] = "`{$col}`";
            $mark = ':' . $col . '_' . count($marks);
            $marks[] = $mark;
            $params[$mark] = $v;
        }

        $sql = sprintf(
            'INSERT INTO `%s` (%s) VALUES (%s)',
            $this->table,
            implode(', ', $cols),
            implode(', ', $marks)
        );
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }

    public function updateOne(array $filter, array $update): MysqlUpdateResult
    {
        $set = $update['$set'] ?? null;
        if (!is_array($set) || $set === []) {
            return new MysqlUpdateResult(0);
        }

        // Count matching rows first (mimics getMatchedCount()).
        $params = [];
        $whereSql = $this->compileWhere($filter, $params);
        $countSql = "SELECT COUNT(*) FROM `{$this->table}` WHERE {$whereSql}";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $matchedCount = (int) $countStmt->fetchColumn();

        if ($matchedCount === 0) {
            return new MysqlUpdateResult(0);
        }

        $setParts = [];
        $params2 = $params;
        foreach ($set as $k => $v) {
            $col = $this->normalizeColumnName((string) $k);
            $ph = ':set_' . $col . '_' . count($params2);
            $setParts[] = "`{$col}` = {$ph}";
            $params2[$ph] = $v;
        }

        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $setParts) . " WHERE {$whereSql} LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params2);

        return new MysqlUpdateResult($matchedCount);
    }

    public function deleteOne(array $filter): MysqlDeleteResult
    {
        $params = [];
        $whereSql = $this->compileWhere($filter, $params);

        $countSql = "SELECT COUNT(*) FROM `{$this->table}` WHERE {$whereSql} LIMIT 1";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $matchedCount = (int) $countStmt->fetchColumn();

        if ($matchedCount === 0) {
            return new MysqlDeleteResult(0);
        }

        $sql = "DELETE FROM `{$this->table}` WHERE {$whereSql} LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return new MysqlDeleteResult((int) $stmt->rowCount());
    }

    public function countDocuments(array $filter = []): int
    {
        $params = [];
        $whereSql = $this->compileWhere($filter, $params);
        $sql = "SELECT COUNT(*) FROM `{$this->table}` WHERE {$whereSql}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function insertMany(array $documents): void
    {
        foreach ($documents as $doc) {
            if (is_array($doc)) {
                $this->insertOne($doc);
            }
        }
    }

    public function deleteMany(array $filter): MysqlDeleteResult
    {
        $params = [];
        $whereSql = $this->compileWhere($filter, $params);
        $sql = "DELETE FROM `{$this->table}` WHERE {$whereSql}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return new MysqlDeleteResult((int) $stmt->rowCount());
    }

    /**
     * Adds `_id` alias from MySQL `id` so existing UI/admin code doesn't break.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function maybeAddMongoLikeId(array $row): array
    {
        if (array_key_exists('id', $row) && !array_key_exists('_id', $row)) {
            $row['_id'] = $row['id'];
        }
        return $row;
    }

    private function compileSort(?array $sort): string
    {
        if (!$sort || $sort === []) {
            return '';
        }

        foreach ($sort as $col => $dir) {
            $colName = $this->normalizeColumnName((string) $col);
            $direction = ((int) $dir) === -1 ? 'DESC' : 'ASC';
            return " ORDER BY `{$colName}` {$direction}";
        }

        return '';
    }

    /**
     * Very small subset of filter language used in this repo:
     * - { field: value }
     * - { '$or': [ {a:v}, {b:v} ] }
     * - { field: { '$regex': '^literal$', '$options': 'i' } }  (exact case-insensitive match)
     */
    private function compileWhere(array $filter, array &$params): string
    {
        if ($filter === [] || $filter === null) {
            return '1=1';
        }

        if (isset($filter['$or']) && is_array($filter['$or'])) {
            $parts = [];
            foreach ($filter['$or'] as $cond) {
                if (!is_array($cond)) {
                    continue;
                }
                $parts[] = $this->compileWhere($cond, $params);
            }
            if ($parts === []) {
                return '1=1';
            }
            return '(' . implode(' OR ', $parts) . ')';
        }

        $parts = [];
        foreach ($filter as $key => $value) {
            if ($key === '$or') {
                continue;
            }

            $col = $this->normalizeColumnName((string) $key);

            // Regex: { column: { $regex: '^xxx$', $options: 'i' } }
            if (is_array($value) && isset($value['$regex']) && is_string($value['$regex'])) {
                $pattern = $value['$regex'];
                $options = (string) ($value['$options'] ?? '');
                $caseInsensitive = strtolower($options) === 'i';

                if ($caseInsensitive && str_starts_with($pattern, '^') && str_ends_with($pattern, '$')) {
                    $literal = $this->unescapeRegexLiteral($pattern);
                    $ph = ':p_' . count($params);
                    $parts[] = "LOWER(`{$col}`) = LOWER({$ph})";
                    $params[$ph] = $literal;
                    continue;
                }
            }

            $ph = ':p_' . count($params);
            $parts[] = "`{$col}` = {$ph}";
            $params[$ph] = $value;
        }

        return $parts === [] ? '1=1' : implode(' AND ', $parts);
    }

    private function normalizeColumnName(string $col): string
    {
        // `_id` is mapped to MySQL `id`.
        if ($col === '_id') {
            $col = 'id';
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $col)) {
            throw new InvalidArgumentException('Invalid column name: ' . $col);
        }

        return $col;
    }

    private function unescapeRegexLiteral(string $regex): string
    {
        // Remove ^ and $ anchors.
        if (str_starts_with($regex, '^')) {
            $regex = substr($regex, 1);
        }
        if (str_ends_with($regex, '$')) {
            $regex = substr($regex, 0, -1);
        }

        // Convert escaped regex meta-chars back to their literal.
        // Example: '\.' => '.', '\/' => '/'.
        return (string) preg_replace('/\\\\(.)/', '$1', $regex);
    }
}

/**
 * @return MysqlDatabase
 */
function db(): MysqlDatabase
{
    static $database = null;

    if ($database !== null) {
        return $database;
    }

    $host = getenv('MYSQL_HOST') ?: '127.0.0.1';
    $port = (int) (getenv('MYSQL_PORT') ?: 3306);
    $user = getenv('MYSQL_USER') ?: 'root';
    $pass = getenv('MYSQL_PASS') ?: '';
    $dbName = getenv('MYSQL_DB') ?: 'aeblogs';

    // Also support existing configs that might define these as constants.
    if (defined('MYSQL_HOST')) {
        $host = (string) MYSQL_HOST;
    }
    if (defined('MYSQL_PORT')) {
        $port = (int) MYSQL_PORT;
    }
    if (defined('MYSQL_USER')) {
        $user = (string) MYSQL_USER;
    }
    if (defined('MYSQL_PASS')) {
        $pass = (string) MYSQL_PASS;
    }
    if (defined('MYSQL_DB')) {
        $dbName = (string) MYSQL_DB;
    }

    $pdoOptions = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ];

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbName);
    try {
        $pdo = new PDO($dsn, $user, $pass, $pdoOptions);
    } catch (PDOException $e) {
        // Windows/XAMPP often fails with localhost; retry TCP loopback directly.
        if (in_array(strtolower($host), ['localhost', '::1'], true)) {
            try {
                $pdo = new PDO(
                    sprintf('mysql:host=127.0.0.1;port=%d;dbname=%s;charset=utf8mb4', $port, $dbName),
                    $user,
                    $pass,
                    $pdoOptions
                );
            } catch (PDOException $e2) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'error' => 'MySQL connection failed',
                    'details' => $e2->getMessage(),
                ]);
                exit;
            }
        } else {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'error' => 'MySQL connection failed',
                'details' => $e->getMessage(),
            ]);
            exit;
        }
    }

    ensure_author_schema($pdo);

    $database = new MysqlDatabase($pdo);
    return $database;
}

/**
 * Create authors table and post author columns if missing (safe for existing DBs).
 */
function ensure_author_schema(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS `authors` (
            `id` int NOT NULL AUTO_INCREMENT,
            `name` varchar(255) NOT NULL,
            `slug` varchar(255) NOT NULL,
            `short_description` varchar(500) DEFAULT NULL,
            `long_description` text,
            `linkedin_url` varchar(500) DEFAULT NULL,
            `profile_image` varchar(500) DEFAULT NULL,
            `meta_title` varchar(255) DEFAULT NULL,
            `meta_description` varchar(500) DEFAULT NULL,
            `og_image` varchar(500) DEFAULT NULL,
            `schema_markup` text,
            `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
            `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `slug` (`slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $authorSeoColumns = [
        'meta_title' => 'ADD COLUMN `meta_title` varchar(255) DEFAULT NULL AFTER `profile_image`',
        'meta_description' => 'ADD COLUMN `meta_description` varchar(500) DEFAULT NULL AFTER `meta_title`',
        'og_image' => 'ADD COLUMN `og_image` varchar(500) DEFAULT NULL AFTER `meta_description`',
        'schema_markup' => 'ADD COLUMN `schema_markup` text DEFAULT NULL AFTER `og_image`',
    ];

    foreach ($authorSeoColumns as $col => $alter) {
        if (schema_column_exists($pdo, 'authors', $col)) {
            continue;
        }
        try {
            $pdo->exec('ALTER TABLE `authors` ' . $alter);
        } catch (PDOException $e) {
            if (!str_contains($e->getMessage(), 'Duplicate column')) {
                throw $e;
            }
        }
    }

    $postsExists = (int) $pdo->query(
        "SELECT COUNT(*) FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'posts'"
    )->fetchColumn();
    if ($postsExists === 0) {
        return;
    }

    $columns = [
        'author_id' => 'ADD COLUMN `author_id` int DEFAULT NULL AFTER `category_id`',
        'author_short_description' => 'ADD COLUMN `author_short_description` varchar(500) DEFAULT NULL AFTER `author_id`',
        'author_long_description' => 'ADD COLUMN `author_long_description` text AFTER `author_short_description`',
        'author_linkedin_url' => 'ADD COLUMN `author_linkedin_url` varchar(500) DEFAULT NULL AFTER `author_long_description`',
    ];

    foreach ($columns as $col => $alter) {
        if (schema_column_exists($pdo, 'posts', $col)) {
            continue;
        }
        try {
            $pdo->exec('ALTER TABLE `posts` ' . $alter);
        } catch (PDOException $e) {
            if (!str_contains($e->getMessage(), 'Duplicate column')) {
                throw $e;
            }
        }
    }

    if (!schema_index_exists($pdo, 'posts', 'idx_posts_author_id')) {
        try {
            $pdo->exec('ALTER TABLE `posts` ADD KEY `idx_posts_author_id` (`author_id`)');
        } catch (PDOException $e) {
            if (!str_contains($e->getMessage(), 'Duplicate key name')) {
                throw $e;
            }
        }
    }

    if (!schema_fk_exists($pdo, 'posts', 'fk_posts_author')) {
        try {
            $pdo->exec(
                'ALTER TABLE `posts`
                 ADD CONSTRAINT `fk_posts_author`
                 FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`)
                 ON DELETE SET NULL ON UPDATE CASCADE'
            );
        } catch (PDOException $e) {
            // FK may already exist with another name or data may block it.
            if (!str_contains($e->getMessage(), 'Duplicate foreign key')
                && !str_contains($e->getMessage(), 'already exists')) {
                // Non-fatal: posts still work without FK.
            }
        }
    }
}

function schema_column_exists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
    );
    $stmt->execute([$table, $column]);
    return (int) $stmt->fetchColumn() > 0;
}

function schema_index_exists(PDO $pdo, string $table, string $index): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?'
    );
    $stmt->execute([$table, $index]);
    return (int) $stmt->fetchColumn() > 0;
}

function schema_fk_exists(PDO $pdo, string $table, string $constraint): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
           AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = \'FOREIGN KEY\''
    );
    $stmt->execute([$table, $constraint]);
    return (int) $stmt->fetchColumn() > 0;
}
