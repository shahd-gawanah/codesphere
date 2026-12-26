<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $course_id = intval($_POST['course_id']);
    $user_name = trim($_POST['user_name']);
    $comment_text = trim($_POST['comment_text']);
    $rating = intval($_POST['rating'] ?? 5);
    
    if (!empty($course_id) && !empty($user_name) && !empty($comment_text)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO course_comments (course_id, user_name, comment_text, rating, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$course_id, $user_name, $comment_text, $rating]);
        } catch (Exception $e) {}
    }
    
    header("Location: course.php?id=" . $course_id);
    exit;
}