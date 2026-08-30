<?php
/**
 * ============================================================
 * FAQ MODEL
 * ============================================================
 * Full CRUD for frequently asked questions shown on the public site.
 */

class FaqModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM faqs WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $question, string $answer): int
    {
        $maxOrder = (int) $this->db->query('SELECT COALESCE(MAX(sort_order), 0) FROM faqs')->fetchColumn();
        $stmt = $this->db->prepare('INSERT INTO faqs (question, answer, sort_order) VALUES (?, ?, ?)');
        $stmt->execute([$question, $answer, $maxOrder + 1]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $question, string $answer): void
    {
        $stmt = $this->db->prepare('UPDATE faqs SET question = ?, answer = ? WHERE id = ?');
        $stmt->execute([$question, $answer, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM faqs WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function reorder(array $orderedIds): void
    {
        $stmt = $this->db->prepare('UPDATE faqs SET sort_order = ? WHERE id = ?');
        foreach ($orderedIds as $position => $id) {
            $stmt->execute([$position + 1, (int) $id]);
        }
    }
}
