<?php
/*
 * Helper functions used across the whole site.
 */

/**
 * Escape a value before printing it in HTML (prevents XSS).
 * Use it for ALL data that comes from the database or the user:
 *     <?= e($row['title']) ?>
 */
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Send the browser to another page and stop the script.
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * CSRF protection for forms.
 * A random token is kept in the session and put in every form as a hidden
 * field. On submit we check that the two match, so other websites cannot
 * send forms in the visitor's name. session_start() must be called first.
 *
 *     <?= csrf_field() ?>                       (inside the <form>)
 *     if (!csrf_check()) { $errors[] = '...'; } (when handling POST)
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_check() {
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $sent);
}

/**
 * Shorten a long text (e.g. a news body) for cards and lists.
 * Returns plain text; still print it with e().
 */
function excerpt($text, $length = 120) {
    $text = trim(strip_tags($text ?? ''));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length)) . '...';
}

/**
 * Save an uploaded image into the uploads folder.
 *
 * Rules: only jpg / png / webp, max 2 MB, saved with a random file name.
 *
 * @param array  $file   One entry from $_FILES, e.g. $_FILES['image']
 * @param string $folder Folder relative to the project root (default 'uploads/')
 * @param string|null $error Filled with a readable message when the upload fails
 * @return string|null The new file name on success, or null on failure / no file.
 *
 * Tip: if the user did not choose a file, null is returned and $error stays
 * empty, so an image can be optional:
 *     $image = upload_image($_FILES['image'], 'uploads/', $uploadError);
 *     if ($uploadError) { $errors[] = $uploadError; }
 */
function upload_image($file, $folder = 'uploads/', &$error = null) {
    $error = null;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    // No file chosen: not an error, the image is simply left empty.
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'The image could not be uploaded. Please try again (max 2 MB).';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {                       // 2 MB max
        $error = 'The image is too large. Maximum size is 2 MB.';
        return null;
    }

    // Check the real file content, not the file name the user sent.
    $type = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$type])) {
        $error = 'Invalid image type. Only JPG, PNG and WEBP are allowed.';
        return null;
    }

    // Random name, so files cannot overwrite each other or be guessed.
    $name = bin2hex(random_bytes(8)) . '.' . $allowed[$type];
    $target = __DIR__ . '/../' . $folder . $name;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $error = 'The image could not be saved on the server.';
        return null;
    }
    return $name;
}
