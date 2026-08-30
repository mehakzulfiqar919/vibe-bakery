<?php
/**
 * ============================================================
 * PRODUCT MODEL
 * ============================================================
 * Full CRUD for bakery products: pricing, description, weight
 * options, stock status, featured flag, and product image.
 */

class ProductModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * All products, newest-category-order first, joined with category name.
     */
    public function getAll(): array
    {
        $sql = 'SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                ORDER BY c.sort_order ASC, p.sort_order ASC, p.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function getByCategory(int $categoryId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE category_id = ? ORDER BY sort_order ASC, id DESC');
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public function getFeatured(): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.is_featured = 1 AND p.stock_status = 'available'
             ORDER BY p.sort_order ASC LIMIT 8"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Create a new product. $data keys: category_id, name, description,
     * price, weights, image, badge, stock_status, is_featured
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO products
                (category_id, name, description, price, weights, image, badge, stock_status, is_featured)
                VALUES (:category_id, :name, :description, :price, :weights, :image, :badge, :stock_status, :is_featured)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':category_id'  => $data['category_id'],
            ':name'         => $data['name'],
            ':description'  => $data['description'],
            ':price'        => $data['price'],
            ':weights'      => $data['weights'],
            ':image'        => $data['image'],
            ':badge'        => $data['badge'],
            ':stock_status' => $data['stock_status'],
            ':is_featured'  => $data['is_featured'] ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE products SET
                category_id = :category_id,
                name = :name,
                description = :description,
                price = :price,
                weights = :weights,
                badge = :badge,
                stock_status = :stock_status,
                is_featured = :is_featured
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':category_id'  => $data['category_id'],
            ':name'         => $data['name'],
            ':description'  => $data['description'],
            ':price'        => $data['price'],
            ':weights'      => $data['weights'],
            ':badge'        => $data['badge'],
            ':stock_status' => $data['stock_status'],
            ':is_featured'  => $data['is_featured'] ? 1 : 0,
            ':id'           => $id,
        ]);
    }

    /**
     * Update just the image filename (called after a successful upload).
     */
    public function updateImage(int $id, string $filename): void
    {
        $stmt = $this->db->prepare('UPDATE products SET image = ? WHERE id = ?');
        $stmt->execute([$filename, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function toggleStock(int $id): void
    {
        $stmt = $this->db->prepare(
            "UPDATE products SET stock_status = IF(stock_status = 'available', 'out_of_stock', 'available') WHERE id = ?"
        );
        $stmt->execute([$id]);
    }

    public function toggleFeatured(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE products SET is_featured = NOT is_featured WHERE id = ?');
        $stmt->execute([$id]);
    }
}
