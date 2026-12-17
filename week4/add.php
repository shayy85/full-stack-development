<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/lib.php';
$levels = getLevels($pdo);
$errors = [];
$data = ['title' => '', 'description' => '', 'weeks' => '', 'level' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = readCourseInput($levels, $errors);
    [$imageFile, $imagePath] = handleUpload($errors);
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO WorkshopW3_Course (Title, Description, Image, Alt, DurationWeeks, LevelID)
                 VALUES (:title, :description, :image, :alt, :weeks, :level)'
            );
            $stmt->execute([
                'title' => $data['title'],
                'description' => $data['description'],
                'image' => $imageFile,
                'alt' => $data['title'],
                'weeks' => $data['weeksInt'],
                'level' => $data['levelInt'],
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    } elseif ($imagePath !== null && is_file($imagePath)) {
        unlink($imagePath);
    }
}
$buttonText = 'Add'; $windowTitle = 'Add Course';
require __DIR__ . '/header.php';
?>

<?php require __DIR__ . '/course_form.php'; ?>
<?php require __DIR__ . '/footer.php'; ?>