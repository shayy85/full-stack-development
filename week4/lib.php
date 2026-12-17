<?php
function e($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

// Old seed images are stored like "musicNvdo/piano.jpg"; uploaded ones are bare filenames in uploads/.
function imgSrc($v) {
    if (strpos($v, '/') !== false) {
        return e($v);
    }
    return 'uploads/' . rawurlencode($v);
}

function getLevels($pdo) {
    return $pdo->query('SELECT LevelID, LevelName FROM WorkshopW3_CourseLevel ORDER BY LevelID')->fetchAll();
}

function readCourseInput(array $levels, array &$errors) {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $weeks = filter_var($_POST['weeks'] ?? '', FILTER_VALIDATE_INT);
    $level = filter_var($_POST['level'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if ($desc === '' || mb_strlen($desc) > 1000) {
        $errors[] = 'Description is required (maximum 1000 characters).';
    }
    if ($weeks === false || $weeks < 1 || $weeks > 52) {
        $errors[] = 'Duration must be a whole number of weeks from 1 to 52.';
    }
    $ids = array_map('strval', array_column($levels, 'LevelID'));
    if ($level === false || !in_array((string) $level, $ids, true)) {
        $errors[] = 'Please choose a valid level.';
    }
    return ['title' => $title, 'description' => $desc, 'weeks' => $_POST['weeks'] ?? '', 'level' => $_POST['level'] ?? '',
            'weeksInt' => $weeks, 'levelInt' => $level];
}

function handleUpload(array &$errors) {
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }
    return [$imageFile, $imagePath];
}

// Only deletes files uploaded through the form (bare filenames), never the old seed images.
function removeUpload($name) {
    if (!empty($name) && strpos($name, '/') === false) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}