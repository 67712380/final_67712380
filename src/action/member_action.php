<?php
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=UTF-8');

$action = $_POST['action'] ?? '';

function jsonResponse(bool $success, string $message, $data = null): void {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function ensureRequiredMembers(PDO $conn): void {
    $requiredMembers = [
        [
            'member_id' => '41970334',
            'fullname' => 'อ.ศรทัศน์ อินทรบุตร',
            'faculty' => 'คณะเทคโนโลยีสารสนเทศ',
        ],
        [
            'member_id' => '41970389',
            'fullname' => 'อ.สิทธิพงษ์ พุทธวงษ์',
            'faculty' => 'คณะเทคโนโลยีสารสนเทศ',
        ],
    ];

    $checkStmt = $conn->prepare('SELECT id FROM members WHERE member_id = :member_id LIMIT 1');
    $insertStmt = $conn->prepare('INSERT INTO members (member_id, fullname, faculty) VALUES (:member_id, :fullname, :faculty)');

    foreach ($requiredMembers as $member) {
        $checkStmt->execute(['member_id' => $member['member_id']]);
        if ($checkStmt->fetch()) {
            continue;
        }

        $insertStmt->execute([
            'member_id' => $member['member_id'],
            'fullname' => $member['fullname'],
            'faculty' => $member['faculty'],
        ]);
    }
}

try {
    if ($action === 'list') {
        ensureRequiredMembers($conn);
        $stmt = $conn->query('SELECT id, member_id, fullname, faculty, created_at FROM members ORDER BY id DESC');
        jsonResponse(true, 'Loaded members', $stmt->fetchAll());
    }

    if ($action === 'insert') {
        $memberId = trim($_POST['member_id'] ?? '');
        $fullName = trim($_POST['fullname'] ?? '');
        $faculty = trim($_POST['faculty'] ?? '');

        if ($memberId === '' || $fullName === '' || $faculty === '') {
            jsonResponse(false, 'member_id, fullname, and faculty are required');
        }

        $sql = 'INSERT INTO members (member_id, fullname, faculty) VALUES (:member_id, :fullname, :faculty)';
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'member_id' => $memberId,
            'fullname' => $fullName,
            'faculty' => $faculty,
        ]);

        jsonResponse(true, 'Member inserted successfully');
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $memberId = trim($_POST['member_id'] ?? '');
        $fullName = trim($_POST['fullname'] ?? '');
        $faculty = trim($_POST['faculty'] ?? '');

        if ($id <= 0 || $memberId === '' || $fullName === '' || $faculty === '') {
            jsonResponse(false, 'id, member_id, fullname, and faculty are required');
        }

        $sql = 'UPDATE members SET member_id = :member_id, fullname = :fullname, faculty = :faculty WHERE id = :id';
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'member_id' => $memberId,
            'fullname' => $fullName,
            'faculty' => $faculty,
        ]);

        jsonResponse(true, 'Member updated successfully');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(false, 'Valid id is required');
        }

        $stmt = $conn->prepare('DELETE FROM members WHERE id = :id');
        $stmt->execute(['id' => $id]);

        jsonResponse(true, 'Member deleted successfully');
    }

    jsonResponse(false, 'Invalid action');
} catch (PDOException $e) {
    if ((int)$e->getCode() === 23000) {
        jsonResponse(false, 'Duplicate member_id');
    }
    jsonResponse(false, 'Database error: ' . $e->getMessage());
}
?>
