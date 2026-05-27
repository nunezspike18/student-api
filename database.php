<?php

class Database {
    private static $instance = null;
    private $conn;

    private string $db_path = __DIR__ . '/../database/students.db';

    private function __construct() {
        $dir = dirname($this->db_path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {
            $this->conn = new PDO('sqlite:' . $this->db_path);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->exec('PRAGMA journal_mode=WAL;');
            $this->initSchema();
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
            exit;
        }
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->conn;
    }

    private function initSchema(): void {
        $this->conn->exec("
            CREATE TABLE IF NOT EXISTS students (
                id        INTEGER PRIMARY KEY AUTOINCREMENT,
                name      TEXT    NOT NULL,
                email     TEXT    NOT NULL UNIQUE,
                course    TEXT    NOT NULL,
                year      INTEGER NOT NULL CHECK(year BETWEEN 1 AND 6),
                gpa       REAL    CHECK(gpa BETWEEN 0.0 AND 4.0),
                created_at TEXT   DEFAULT (datetime('now')),
                updated_at TEXT   DEFAULT (datetime('now'))
            );

            CREATE TRIGGER IF NOT EXISTS update_students_timestamp
            AFTER UPDATE ON students
            BEGIN
                UPDATE students SET updated_at = datetime('now') WHERE id = NEW.id;
            END;
        ");
    }
}
