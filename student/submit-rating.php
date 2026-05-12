<?php
require_once '../includes/db.php';
require_once '../includes/session.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $course_id = $_POST['course_id'];
    $rating = (int)$_POST['rating'];
    $review = trim($_POST['review']);

    if ($rating >= 1 && $rating <= 5) {
        executeQuery("INSERT INTO ratings (user_id, course_id, rating, review) 
                     VALUES (?, ?, ?, ?) 
                     ON DUPLICATE KEY UPDATE rating = ?, review = ?", 
                     [$user_id, $course_id, $rating, $review, $rating, $review], "iiisis");
        
        header("Location: course-watch.php?id=$course_id&success=1");
    } else {
        header("Location: course-watch.php?id=$course_id&error=invalid_rating");
    }
    exit();
}
?>
