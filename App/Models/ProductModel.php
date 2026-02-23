<?php
declare(strict_types=1);

final class ProductModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    public function getAll(): array
    {
        $db = "SELECT
                   `ProductID` AS id,
                   `Product Name` AS name,
                     `Product Description` AS description,
                     `Product Cost` AS price
                FROM products
                ORDER BY `ProductID` ASC";

        return $this->pdo->query($db)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $db = "SELECT
                   `ProductID` AS id,
                   `Product Name` AS name,
                     `Product Description` AS description,
                     `Product Cost` AS price
                FROM products
                WHERE `ProductID` = :id";

        $stmt = $this->pdo->prepare($db);
        $stmt->execute(['id' => $id]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        return $product ?: null;
    }

}