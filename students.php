<?php

class StudentsController {

    public function __construct(private PDO $db) {}

    // ── GET /students ─────────────────────────────────────────────────────────
    public function getAll(): void {
        $search = $_GET['search'] ?? null;
        $course = $_GET['course'] ?? null;
        $year   = isset($_GET['year']) ? (int) $_GET['year'] : null;

        $sql    = 'SELECT * FROM students WHERE 1=1';
        $params = [];

        if ($search) {
            $sql .= ' AND (name LIKE :search OR email LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }
        if ($course) {
            $sql .= ' AND course = :course';
            $params[':course'] = $course;
        }
        if ($year) {
            $sql .= ' AND year = :year';
            $params[':year'] = $year;
        }

        $sql .= ' ORDER BY name ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'count'   => count($students),
            'data'    => $students,
        ], JSON_PRETTY_PRINT);
    }

    // ── GET /students/{id} ───────────────────────────────────────────────────
    public function getOne(int $id): void {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();

        if (!$student) {
            $this->respond(404, "Student with ID $id not found");
            return;
        }

        http_response_code(200);
        echo json_encode(['success' => true, 'data' => $student], JSON_PRETTY_PRINT);
    }

    // ── POST /students ────────────────────────────────────────────────────────
    public function create(): void {
        $body = $this->parseBody();
        $err  = $this->validate($body);
        if ($err) { $this->respond(422, $err); return; }

        try {
            $stmt = $this->db->prepare('
                INSERT INTO students (name, email, course, year, gpa)
                VALUES (:name, :email, :course, :year, :gpa)
            ');
            $stmt->execute([
                ':name'   => trim($body['name']),
                ':email'  => strtolower(trim($body['email'])),
                ':course' => trim($body['course']),
                ':year'   => (int) $body['year'],
                ':gpa'    => isset($body['gpa']) ? (float) $body['gpa'] : null,
            ]);

            $newId   = (int) $this->db->lastInsertId();
            $created = $this->findById($newId);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Student created successfully',
                'data'    => $created,
            ], JSON_PRETTY_PRINT);

        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE')) {
                $this->respond(409, 'A student with that email already exists');
            } else {
                $this->respond(500, 'Failed to create student: ' . $e->getMessage());
            }
        }
    }

    // ── PUT /students/{id} ───────────────────────────────────────────────────
    public function update(int $id): void {
        if (!$this->findById($id)) {
            $this->respond(404, "Student with ID $id not found");
            return;
        }

        $body = $this->parseBody();
        $err  = $this->validate($body);
        if ($err) { $this->respond(422, $err); return; }

        try {
            $stmt = $this->db->prepare('
                UPDATE students
                SET name = :name, email = :email, course = :course,
                    year = :year, gpa = :gpa
                WHERE id = :id
            ');
            $stmt->execute([
                ':name'   => trim($body['name']),
                ':email'  => strtolower(trim($body['email'])),
                ':course' => trim($body['course']),
                ':year'   => (int) $body['year'],
                ':gpa'    => isset($body['gpa']) ? (float) $body['gpa'] : null,
                ':id'     => $id,
            ]);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Student updated successfully',
                'data'    => $this->findById($id),
            ], JSON_PRETTY_PRINT);

        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE')) {
                $this->respond(409, 'A student with that email already exists');
            } else {
                $this->respond(500, 'Failed to update student: ' . $e->getMessage());
            }
        }
    }

    // ── DELETE /students/{id} ─────────────────────────────────────────────────
    public function delete(int $id): void {
        $student = $this->findById($id);
        if (!$student) {
            $this->respond(404, "Student with ID $id not found");
            return;
        }

        $this->db->prepare('DELETE FROM students WHERE id = :id')
                 ->execute([':id' => $id]);

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => "Student '{$student['name']}' deleted successfully",
        ], JSON_PRETTY_PRINT);
    }

    // ── Private Helpers ───────────────────────────────────────────────────────
    private function parseBody(): array {
        return (array) json_decode(file_get_contents('php://input'), true);
    }

    private function validate(array $body): ?string {
        if (empty($body['name']))   return 'Field "name" is required';
        if (empty($body['email']))  return 'Field "email" is required';
        if (!filter_var($body['email'], FILTER_VALIDATE_EMAIL))
                                    return 'Field "email" must be a valid email address';
        if (empty($body['course'])) return 'Field "course" is required';
        if (!isset($body['year']) || !is_numeric($body['year']) ||
            $body['year'] < 1 || $body['year'] > 6)
                                    return 'Field "year" must be a number between 1 and 6';
        if (isset($body['gpa']) && ($body['gpa'] < 0 || $body['gpa'] > 4.0))
                                    return 'Field "gpa" must be between 0.0 and 4.0';
        return null;
    }

    private function findById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    private function respond(int $code, string $message): void {
        http_response_code($code);
        echo json_encode(['success' => false, 'message' => $message], JSON_PRETTY_PRINT);
        exit;
    }
}
