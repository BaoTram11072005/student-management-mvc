<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
// Dùng chung cho Thêm ($isEdit = false) và Sửa ($isEdit = true)
$formAction = $isEdit
    ? "index.php?action=user-edit&id=" . urlencode($user->username)
    : "index.php?action=user-create";
?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header <?= $isEdit ? 'bg-warning' : 'bg-success text-white' ?>">
            <h4 class="mb-0"><?= $isEdit ? 'CẬP NHẬT TÀI KHOẢN' : 'THÊM MỚI TÀI KHOẢN' ?></h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= $formAction ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" maxlength="50"
                           value="<?= htmlspecialchars($user->username ?? '') ?>"
                           <?= $isEdit ? 'readonly' : 'required' ?>>
                    <?php if ($isEdit): ?>
                        <div class="form-text">Tên đăng nhập không được sửa.</div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?= $isEdit ? 'Mật khẩu mới' : 'Mật khẩu' ?></label>
                    <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
                    <div class="form-text">
                        <?= $isEdit ? 'Để trống nếu không muốn đổi mật khẩu.' : 'Ít nhất 6 ký tự.' ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nhập lại mật khẩu</label>
                    <input type="password" name="confirm_password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <?php foreach (UserModel::ROLES as $value => $label): ?>
                            <option value="<?= $value ?>" <?= ($user->role ?? 'user') === $value ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-success' ?>">
                    <?= $isEdit ? 'Cập nhật' : 'Tạo tài khoản' ?>
                </button>
                <a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
