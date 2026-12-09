<?php
include 'block/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$articleId = (int)($_POST['article_id'] ?? 0);
$back = $_POST['back'] ?? 'index.php';

if ($articleId > 0) {
    $st = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND article_id = ?");
    $st->execute([$_SESSION['user_id'], $articleId]);
    if ($st->fetch()) {
        $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND article_id = ?")
            ->execute([$_SESSION['user_id'], $articleId]);
    } else {
        $pdo->prepare("INSERT INTO favorites (user_id, article_id) VALUES (?,?)")
            ->execute([$_SESSION['user_id'], $articleId]);
    }
}
header('Location: ' . $back);
exit;