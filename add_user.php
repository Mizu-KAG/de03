<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if ($pdo === null) {
    header('Location: index.php?msg=dberr');
    exit;
}

$name = trim($_POST['name'] ?? '');
if ($name === '') {
    header('Location: index.php?msg=empty');
    exit;
}

if (function_exists('mb_substr')) {
    $name = mb_substr($name, 0, 100, 'UTF-8');
} else {
    $name = substr($name, 0, 100);
}

try {
    $stmt = $pdo->prepare('INSERT INTO `user` (name) VALUES (:name)');
    $stmt->execute([':name' => $name]);
    header('Location: index.php?msg=ok');
} catch (PDOException $e) {
    header('Location: index.php?msg=dberr');
}
exit;