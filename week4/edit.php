<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/lib.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT CourseID, Title, Description, Image, DurationWeeks, LevelID FROM WorkshopW3_Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}
$levels = getLevels($pdo);
$errors = [];
$data = [
    'title' => $record['Title'],
    'description' => $record['Description'] ?? '',
    'weeks' => $record['DurationWeeks'],
    'level' => $record['LevelID'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = readCourseInput($levels, $errors);
    [$imageFile, $imagePath] = handleUpload($errors);
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE WorkshopW3_Course
                 SET Title = :title, Description = :description, DurationWeeks = :weeks, LevelID = :level,
                     Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $data['title'],
                'description' => $data['description'],
                'weeks' => $data['weeksInt'],
                'level' => $data['levelInt'],
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);
            if ($imageFile !== null) {
                removeUpload($record['Image']);
            }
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
$buttonText = 'Save changes'; $windowTitle = 'Edit Course';
require __DIR__ . '/header.php';
?>

<?php require __DIR__ . '/course_form.php'; ?>
<?php require __DIR__ . '/footer.php'; ?>