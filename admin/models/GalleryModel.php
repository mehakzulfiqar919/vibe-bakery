<?php
/**
 * ============================================================
 * GALLERY MODEL
 * ============================================================
 * Full CRUD for the public gallery grid (image + caption).
 */

class GalleryModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM gallery WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $image, string $caption): int
    {
        $maxOrder = (int) $this->db->query('SELECT COALESCE(MAX(sort_order), 0) FROM gallery')->fetchColumn();
        $stmt = $this->db->prepare('INSERT INTO gallery (image, caption, sort_order) VALUES (?, ?, ?)');
        $stmt->execute([$image, $caption, $maxOrder + 1]);
        return (int) $this->db->lastInsertId();
    }

    public function updateCaption(int $id, string $caption): void
    {
        $stmt = $this->db->prepare('UPDATE gallery SET caption = ? WHERE id = ?');
        $stmt->execute([$caption, $id]);
    }

    public function updateImage(int $id, string $filename): void
    {
        $stmt = $this->db->prepare('UPDATE gallery SET image = ? WHERE id = ?');
        $stmt->execute([$filename, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM gallery WHERE id = ?');
        $stmt->execute([$id]);
    }
}
