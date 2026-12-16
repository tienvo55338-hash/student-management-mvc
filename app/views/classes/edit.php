<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark"><h4 class="mb-0">CẬP NHẬT LỚP HỌC</h4></div>
        <div class="card-body">
            <?php if ($error !== ''): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <form method="POST" action="index.php?action=class-edit&id=<?= rawurlencode($class['class_code']) ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" name="class_code" class="form-control" value="<?= htmlspecialchars($class['class_code'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                    <div class="form-text">Mã lớp là khóa chính nên không thể thay đổi.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" maxlength="100" required value="<?= htmlspecialchars($class['class_name'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Ngành đào tạo</label>
                    <select name="major_code" class="form-select" required>
                        <option value="">-- Chọn ngành --</option>
                        <?php foreach ($majors as $major): ?>
                            <option value="<?= htmlspecialchars($major['major_code'], ENT_QUOTES, 'UTF-8') ?>" <?= $class['major_code'] === $major['major_code'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($major['major_name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($major['major_code'], ENT_QUOTES, 'UTF-8') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
