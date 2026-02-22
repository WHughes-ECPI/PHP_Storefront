<?php
require_once __DIR__ . '/config.php';

// Get a shared PDO instance.
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    try {
        $pdo = new PDO(
            $dsn,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        // In production you'd log this instead of showing it.
        die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
    }
}

// Read all products.
function getAllProducts(): array
{
    $pdo = getPDO();
    // Column names contain spaces in the provided SQL, so we must quote them.
    $sql = 'SELECT `ProductID` AS product_id,
                   `Product Name` AS name,
                   `Product Description` AS description,
                   `Product Cost` AS cost
            FROM `products`
            ORDER BY `ProductID` ASC';

    return $pdo->query($sql)->fetchAll();
}

//Read a single product by id.
function getProductById(int $productId): ?array
{
    $pdo = getPDO();
    $sql = 'SELECT `ProductID` AS product_id,
                   `Product Name` AS name,
                   `Product Description` AS description,
                   `Product Cost` AS cost
            FROM `products`
            WHERE `ProductID` = ?';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    return $product ?: null;
}

?>