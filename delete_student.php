<?php
/**
 * delete_student.php - Delete Student
 * Accepts student id via GET. If from=teacher, redirect to teacher_dashboard; else view_students.
 */

session_start();
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$from_teacher = isset($_GET['from']) && $_GET['from'] === 'teacher';

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

if ($from_teacher && !empty($_SESSION['role']) && $_SESSION['role'] === 'teacher') {
    header('Location: teacher_dashboard.php');
} else {
    header('Location: login.php');
}
exit;
