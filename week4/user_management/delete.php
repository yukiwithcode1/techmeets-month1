<?php
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

header('Location: index.php');
exit;
