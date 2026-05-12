<?php
// db.php - Hybrid Database connection (SQLite for maximum portability)

$db_file = __DIR__ . '/../lms.db';

try {
    // Use PDO SQLite for reliability and security
    $conn = new PDO("sqlite:$db_file");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

/**
 * Securely execute a query using prepared statements
 */
function executeQuery($sql, $params = [], $types = "") {
    global $conn;
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Fetch a single result as associative array
 */
function fetchOne($sql, $params = [], $types = "") {
    $stmt = executeQuery($sql, $params, $types);
    return $stmt ? $stmt->fetch() : null;
}

/**
 * Fetch all results as associative array
 */
function fetchAll($sql, $params = [], $types = "") {
    $stmt = executeQuery($sql, $params, $types);
    return $stmt ? $stmt->fetchAll() : [];
}

/**
 * Get the last inserted ID
 */
function getLastId() {
    global $conn;
    return $conn->lastInsertId();
}
?>
