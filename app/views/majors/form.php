<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
// Dùng chung cho Thêm ($isEdit = false) và Sửa ($isEdit = true)
$formAction = $isEdit
    ? "index.php?action=major-edit&id=" . urlencode($major->major_code)
    : "index.php?action=major-create";
?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header <?= $isEdit ? 'bg-warning' : 'bg-success text-white' ?>">
            <h4 class="mb-0"><?= $isEdit ? 'CẬP NHẬT CHUYÊN NGÀNH' : 'THÊM MỚI CHUYÊN NGÀNH' ?></h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= $formAction ?>">
                <div class="mb-3">
                    <label class="form-label">Mã ngành</label>
                    <input type="text" name="major_code" class="form-control" maxlength="10"
                           placeholder="Ví dụ: KTPM"
                           value="<?= htmlspecialchars($major->major_code ?? '') ?>"
                           <?= $isEdit ? 'readonly' : 'required' ?>>
                    <?php if ($isEdit): ?>
                        <div class="form-text">Mã ngành là khóa chính nên không được sửa.</div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên ngành</label>
                    <input type="text" name="major_name" class="form-control" required
                           placeholder="Ví dụ: Kỹ thuật phần mềm"
                           value="<?= htmlspecialchars($major->major_name ?? '') ?>">
                </div>
                <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-success' ?>">
                    <?= $isEdit ? 'Cập nhật' : 'Lưu chuyên ngành' ?>
                </button>
                <a href="index.php?action=majors" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
