<?php
// app/views/layouts/sidebar.php
$currentAction = isset($_GET['action']) ? $_GET['action'] : 'students';
$isAdmin = isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
// Hàm nhỏ để đánh dấu menu đang chọn
$menuActive = function ($prefix) use ($currentAction) {
    return strpos($currentAction, $prefix) === 0 ? 'active' : '';
};
?>
<div class="col-md-3">
    <div class="list-group mb-4">
        <a href="index.php?action=students" class="list-group-item list-group-item-action fw-bold <?= $menuActive('student') ?>">
            Quản lý Sinh viên
        </a>
        <a href="index.php?action=classes" class="list-group-item list-group-item-action fw-bold <?= $menuActive('class') ?>">
            Quản lý Lớp
        </a>
        <a href="index.php?action=majors" class="list-group-item list-group-item-action fw-bold <?= $menuActive('major') ?>">
            Quản lý Chuyên ngành
        </a>
        <?php if ($isAdmin): ?>
            <a href="index.php?action=users" class="list-group-item list-group-item-action fw-bold <?= $menuActive('user') ?>">
                Quản lý Tài khoản
            </a>
        <?php endif; ?>
    </div>

    <?php // Khung "Lọc theo Lớp" chỉ hiện ở trang sinh viên ?>
    <?php if (strpos($currentAction, 'student') === 0 && !empty($classes)): ?>
    <div class="card">
        <div class="card-header bg-secondary text-white fw-bold">
            Lọc theo Lớp
        </div>
        <div class="list-group list-group-flush">
            <a href="index.php?action=students"
               class="list-group-item list-group-item-action <?= !isset($_GET['class_code']) ? 'fw-bold text-primary bg-light' : '' ?>">
                Tất cả Sinh viên
            </a>
            <?php foreach ($classes as $c): ?>
                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (isset($_GET['class_code']) && $_GET['class_code'] == $c['class_code']) ? 'fw-bold text-primary bg-light' : '' ?>">
                    <?= htmlspecialchars($c['class_name']) ?>
                    <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($c['class_code']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
