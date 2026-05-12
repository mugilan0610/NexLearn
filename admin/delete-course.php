<?php
require_once '../includes/db.php';
require_once '../includes/session.php';

requireAdmin();

$id = $_GET['id'] ?? null;

if ($id) {
    // Delete Lessons first (Foreign Key constraint handling)
    executeQuery("DELETE FROM lessons WHERE course_id = ?", [$id], "i");
    
    // Delete Ratings
    executeQuery("DELETE FROM ratings WHERE course_id = ?", [$id], "i");
    
    // Delete Progress
    executeQuery("DELETE FROM progress WHERE lesson_id IN (SELECT id FROM lessons WHERE course_id = ?)", [$id], "i");
    
    // Delete the Course
    executeQuery("DELETE FROM courses WHERE id = ?", [$id], "i");
}

header("Location: ../student/dashboard.php");
exit();
?>
