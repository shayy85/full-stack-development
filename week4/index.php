<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/lib.php';
$levels = getLevels($pdo);
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM WorkshopW3_Course c LEFT JOIN WorkshopW3_CourseLevel l ON c.LevelID = l.LevelID';
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$sql = 'SELECT c.CourseID, c.Title, c.Description, c.Image, c.Alt, c.DurationWeeks, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
require __DIR__ . '/header.php';
?>
<div class="window draggable">
    <div class="title-bar">
        <div class="title-bar-text">Search</div>
        <div class="title-bar-controls"><button type="button" aria-label="Minimize"></button></div>
    </div>
    <div class="window-body">
        <form method="get" action="index.php" class="searchbar">
            <input type="text" name="q" placeholder="Search courses" value="<?= e($search) ?>">
            <select name="filter">
                <option value="">All levels</option>
<?php foreach ($levels as $lv): ?>
                <option value="<?= (int) $lv['LevelID'] ?>"<?= $filter === (string) $lv['LevelID'] ? ' selected' : '' ?>><?= e($lv['LevelName']) ?></option>
<?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
            <a class="btn" href="index.php">Reset</a>
        </form>
    </div>
</div>

<?php if (!$rows): ?>
<div class="window narrow draggable">
    <div class="title-bar"><div class="title-bar-text">Courses</div></div>
    <div class="window-body"><p>No records found.</p></div>
</div>
<?php endif; ?>

<div class="grid">
<?php foreach ($rows as $row): ?>
    <div class="window draggable">
        <div class="title-bar">
            <div class="title-bar-text"><?= e($row['Title']) ?></div>
            <div class="title-bar-controls"><button type="button" aria-label="Minimize"></button></div>
        </div>
        <div class="window-body">
            <div class="sunken-panel">
<?php if (!empty($row['Image'])): ?>
                <img class="thumb" src="<?= imgSrc($row['Image']) ?>" alt="<?= e($row['Alt'] ?? $row['Title']) ?>">
<?php else: ?>
                <div class="noimg">No image</div>
<?php endif; ?>
            </div>
            <p class="desc"><?= e($row['Description'] ?? '') ?></p>
            <div class="actions">
                <a class="btn" href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                <a class="btn" href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
            </div>
        </div>
        <div class="status-bar">
            <p class="status-bar-field"><?= e($row['LevelName'] ?? 'No level') ?></p>
            <p class="status-bar-field"><?= (int) $row['DurationWeeks'] ?> weeks</p>
        </div>
    </div>
<?php endforeach; ?>
</div>

<div class="window narrow draggable">
    <div class="title-bar">
        <div class="title-bar-text">Pages</div>
        <div class="title-bar-controls"><button type="button" aria-label="Minimize"></button></div>
    </div>
    <div class="window-body">
        <div class="pages">
<?php
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }
    $url = 'index.php?' . http_build_query($linkParams);
    $cls = $i === $page ? 'btn current' : 'btn';
    echo '            <a class="' . $cls . '" href="' . e($url) . '">' . $i . '</a>' . "\n";
}
?>
        </div>
    </div>
    <div class="status-bar">
        <p class="status-bar-field"><?= $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?></p>
        <p class="status-bar-field">Page <?= $page ?> of <?= $totalPages ?></p>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>