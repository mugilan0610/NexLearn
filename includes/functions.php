<?php
// functions.php - Business logic and utility functions

/**
 * Calculate Daily Streak
 */
function updateStreak($user_id) {
    global $conn;
    $user = fetchOne("SELECT last_login, streak FROM users WHERE id = ?", [$user_id], "i");
    
    if (!$user) return;

    $lastLogin = $user['last_login'] ? strtotime($user['last_login']) : null;
    $today = strtotime(date("Y-m-d"));
    $streak = $user['streak'];

    if ($lastLogin === null) {
        $streak = 1;
    } else {
        $diff = ($today - $lastLogin) / 86400;
        if ($diff == 1) {
            $streak++;
        } elseif ($diff > 1) {
            $streak = 1;
        }
    }

    executeQuery("UPDATE users SET streak = ?, last_login = CURRENT_DATE WHERE id = ?", [$streak, $user_id], "ii");
    return $streak;
}

/**
 * Performance Score Formula:
 * Score = (0.4 * Completion) + (0.3 * Quiz) + (0.3 * Consistency)
 * Note: Quiz is omitted for now as requested, normalized to 0.5 * Completion + 0.5 * Consistency
 */
function calculatePerformanceScore($completion_rate, $streak) {
    $consistency = min($streak / 30, 1) * 100; // Normalize 30 day streak to 100%
    return (0.6 * $completion_rate) + (0.4 * $consistency);
}

/**
 * Get Course Completion Percentage
 */
function getCompletionPercentage($user_id, $course_id) {
    global $conn;
    
    $total_sql = "SELECT COUNT(*) as total FROM lessons WHERE course_id = ?";
    $total = fetchOne($total_sql, [$course_id], "i")['total'];
    
    if ($total == 0) return 0;
    
    $completed_sql = "SELECT COUNT(*) as completed FROM progress p 
                      JOIN lessons l ON p.lesson_id = l.id 
                      WHERE p.user_id = ? AND l.course_id = ? AND p.completed = 1";
    $completed = fetchOne($completed_sql, [$user_id, $course_id], "ii")['completed'];
    
    return round(($completed / $total) * 100);
}

/**
 * Format time from seconds to human readable
 */
function formatTime($minutes) {
    $h = floor($minutes / 60);
    $m = $minutes % 60;
    return ($h > 0 ? $h . "h " : "") . $m . "m";
}
?>
