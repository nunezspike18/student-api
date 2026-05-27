<?php
/**
 * Seed Script — run once to populate sample students
 * Usage:  php seed.php
 */

require_once __DIR__ . '/config/database.php';

$db = Database::getInstance()->getConnection();

$students = [
    ['Maria Santos',    'maria.santos@email.com',    'Computer Science',      2, 3.8],
    ['Juan dela Cruz',  'juan.delacruz@email.com',   'Information Technology',1, 3.2],
    ['Ana Reyes',       'ana.reyes@email.com',        'Computer Engineering',  3, 3.6],
    ['Carlo Mendoza',   'carlo.mendoza@email.com',    'Computer Science',      4, 2.9],
    ['Liza Fernandez',  'liza.fernandez@email.com',   'Information Systems',   2, 3.5],
    ['Paolo Aquino',    'paolo.aquino@email.com',     'Computer Engineering',  1, 3.1],
    ['Sofia Garcia',    'sofia.garcia@email.com',     'Computer Science',      3, 3.9],
    ['Miguel Torres',   'miguel.torres@email.com',    'Information Technology',4, 2.7],
];

$stmt = $db->prepare('
    INSERT OR IGNORE INTO students (name, email, course, year, gpa)
    VALUES (:name, :email, :course, :year, :gpa)
');

$count = 0;
foreach ($students as [$name, $email, $course, $year, $gpa]) {
    $stmt->execute([':name' => $name, ':email' => $email,
                    ':course' => $course, ':year' => $year, ':gpa' => $gpa]);
    $count += $stmt->rowCount();
}

echo "✅ Seeded $count student(s) successfully.\n";
