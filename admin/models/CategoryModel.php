<?php
/**
 * ============================================================
 * CATEGORY MODEL
 * ============================================================
 * Full CRUD for product categories, plus sort-order management
 * so the admin can control display order on the public menu.
 */

class CategoryModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY sort_order ASC, id ASC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $slug): int
    {
        // New categories go to the end of the order by default
        $maxOrder = (int) $this->db->query('SELECT COALESCE(MAX(sort_order), 0) FROM categories')->fetchColumn();

        $stmt = $this->db->prepare('INSERT INTO categories (name, slug, sort_order) VALUES (?, ?, ?)');
        $stmt->execute([$name, $slug, $maxOrder + 1]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name, string $slug): void
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = ?, slug = ? WHERE id = ?');
        $stmt->execute([$name, $slug, $id]);
    }

    public function delete(int $id): void
    {
        // ON DELETE CASCADE in the schema also removes products in this category —
        // we warn about that in the admin UI before allowing deletion.
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
    }

    /**
     * Persist a new category display order.
     * @param int[] $orderedIds Category IDs in the desired order.
     */
    public function reorder(array $orderedIds): void
    {
        $stmt = $this->db->prepare('UPDATE categories SET sort_order = ? WHERE id = ?');
        foreach ($orderedIds as $position => $id) {
            $stmt->execute([$position + 1, (int) $id]);
        }
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE slug = ? AND id != ?');
            $stmt->execute([$slug, $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE slug = ?');
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetchColumn();
    }
}
