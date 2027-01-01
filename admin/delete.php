<?php
session_start();
require __DIR__ . '/helpers.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = is_string($_POST['id'] ?? null) ? $_POST['id'] : '';
    $blogs = load_blogs();

    foreach ($blogs as $i => $b) {
        if (isset($b['id']) && (string)$b['id'] === $id) {
            delete_uploaded_image($b['image'] ?? null);
            unset($blogs[$i]);
            save_blogs($blogs);
            break;
        }
    }
}

header("Location: index.php");
exit;
