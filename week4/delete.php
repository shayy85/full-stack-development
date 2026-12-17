<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/lib.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT CourseID, Title, Image FROM WorkshopW3_Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM WorkshopW3_Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        removeUpload($record['Image']);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
require __DIR__ . '/header.php';
?>
<div class="window narrow draggable">
    <div class="title-bar">
        <div class="title-bar-text">Confirm delete</div>
        <div class="title-bar-controls">
            <button type="button" aria-label="Minimize"></button>
            <button type="button" aria-label="Close" onclick="location.href='index.php'"></button>
        </div>
    </div>
    <div class="window-body">
<?php if ($error): ?>
        <div class="window errorbox">
            <div class="title-bar"><div class="title-bar-text">Error</div></div>
            <div class="window-body"><?= e($error) ?></div>
        </div>
<?php endif; ?>
        <div class="confirm">
            <div class="warn-icon">!</div>
            <p>Are you sure you want to delete <strong><?= e($record['Title']) ?></strong>?</p>
        </div>
        <form method="post" class="formactions">
            <button type="submit">Yes, delete</button>
            <a class="btn" href="index.php">Cancel</a>
        </form>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>