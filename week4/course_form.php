<div class="window narrow draggable">
    <div class="title-bar">
        <div class="title-bar-text"><?= e($windowTitle) ?></div>
        <div class="title-bar-controls">
            <button type="button" aria-label="Minimize"></button>
            <button type="button" aria-label="Close" onclick="location.href='index.php'"></button>
        </div>
    </div>
    <div class="window-body">
<?php if ($errors): ?>
        <div class="window errorbox">
            <div class="title-bar"><div class="title-bar-text">Error</div></div>
            <div class="window-body">
                <ul>
<?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
<?php endforeach; ?>
                </ul>
            </div>
        </div>
<?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="field-row-stacked">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?= e($data['title']) ?>">
            </div>
            <div class="field-row-stacked">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= e($data['description']) ?></textarea>
            </div>
            <div class="field-row-stacked">
                <label for="weeks">Duration (weeks)</label>
                <input type="number" id="weeks" name="weeks" min="1" max="52" value="<?= e($data['weeks']) ?>">
            </div>
            <div class="field-row-stacked">
                <label for="level">Level</label>
                <select id="level" name="level">
                    <option value="">Choose a level</option>
<?php foreach ($levels as $lv): ?>
                    <option value="<?= (int) $lv['LevelID'] ?>"<?= (string) $data['level'] === (string) $lv['LevelID'] ? ' selected' : '' ?>><?= e($lv['LevelName']) ?></option>
<?php endforeach; ?>
                </select>
            </div>
            <div class="field-row-stacked">
                <label for="file">Image</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
                <small>JPG, PNG or WEBP, maximum 2 MB.</small>
            </div>
            <div class="formactions">
                <button type="submit"><?= e($buttonText) ?></button>
                <a class="btn" href="index.php">Cancel</a>
            </div>
        </form>
    </div>
</div>