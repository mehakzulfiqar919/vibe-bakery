<?php
/**
 * ============================================================
 * SETTINGS MODEL
 * ============================================================
 * Handles the single `settings` key/value table, which powers
 * Hero, About, Contact, and Website (branding) admin sections.
 * All queries use prepared statements.
 */

class SettingsModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Fetch ALL settings as an associative array [key => value].
     * Used once on every page load (frontend + admin) to hydrate content.
     */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT setting_key, setting_value FROM settings');
        $rows = $stmt->fetchAll();

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    /**
     * Get a single setting value, with an optional fallback default.
     */
    public function get(string $key, string $default = ''): string
    {
        $stmt = $this->db->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        return $value !== false ? $value : $default;
    }

    /**
     * Update (or insert) a single setting.
     */
    public function set(string $key, string $value): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $stmt->execute([$key, $value]);
    }

    /**
     * Update many settings at once from an associative array.
     * Used by each admin settings form (Hero, About, Contact, Website).
     */
    public function setMany(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        foreach ($data as $key => $value) {
            $stmt->execute([$key, $value]);
        }
    }
}
