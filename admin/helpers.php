<?php
// Shared helpers for the admin pages.

const BLOGS_FILE = __DIR__ . '/../data/blogs.json';
const UPLOAD_DIR = __DIR__ . '/../uploads/';
const MAX_IMAGE_SIZE = 5 * 1024 * 1024;
const ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

function require_login(): void
{
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }
}

function load_blogs(): array
{
    $blogs = is_file(BLOGS_FILE) ? json_decode((string) file_get_contents(BLOGS_FILE), true) : [];

    return is_array($blogs) ? $blogs : [];
}

function save_blogs(array $blogs): void
{
    file_put_contents(
        BLOGS_FILE,
        json_encode(array_values($blogs), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        LOCK_EX
    );
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return is_string($_POST['csrf_token'] ?? null)
        && hash_equals(csrf_token(), $_POST['csrf_token']);
}

/**
 * Validates and stores an uploaded image.
 * Returns the stored path relative to the project root, or an error message in $error.
 */
function store_uploaded_image(array $file, ?string &$error): ?string
{
    $error = null;

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_INI_SIZE
        || ($file['error'] ?? null) === UPLOAD_ERR_FORM_SIZE
        || ($file['size'] ?? 0) > MAX_IMAGE_SIZE) {
        $error = "Rasm hajmi 5 MB dan oşmasligi kerak!";
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $error = "Faylni yuklaşda xatolik yuz berdi!";
        return null;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $error = "Faqat JPG, PNG yoki WEBP rasm yuklaş mumkin!";
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $fileName = time() . '_' . bin2hex(random_bytes(6)) . '.' . ALLOWED_IMAGE_TYPES[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $fileName)) {
        $error = "Faylni yuklaşda xatolik yuz berdi!";
        return null;
    }

    return 'uploads/' . $fileName;
}

/** Deletes an image that lives in uploads/ (never remote URLs or other paths). */
function delete_uploaded_image(?string $path): void
{
    if (!is_string($path) || !preg_match('#^uploads/[A-Za-z0-9._-]+$#', $path)) {
        return;
    }

    $file = UPLOAD_DIR . basename($path);
    if (is_file($file)) {
        unlink($file);
    }
}
