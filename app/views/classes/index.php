<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-1">QUẢN LÝ LỚP HỌC</h4>
            <div class="text-muted">Danh sách lớp, ngành đào tạo và số lượng sinh viên.</div>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?action=students" class="btn btn-outline-secondary">Danh sách sinh viên</a>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp</a>
        </div>
    </div>

    <?php if (($_GET['success'] ?? '') === 'created'): ?>
        <div class="alert alert-success">Thêm lớp học thành công.</div>
    <?php elseif (($_GET['success'] ?? '') === 'updated'): ?>
        <div class="alert alert-success">Cập nhật lớp học thành công.</div>
    <?php elseif (($_GET['success'] ?? '') === 'deleted'): ?>
        <div class="alert alert-success">Xóa lớp học thành công.</div>
    <?php endif; ?>

    <?php if (($_GET['error'] ?? '') === 'hasstudents'): ?>
        <div class="alert alert-warning">Không thể xóa lớp đang có sinh viên. Hãy chuyển sinh viên sang lớp khác hoặc xử lý dữ liệu trước.</div>
    <?php elseif (($_GET['error'] ?? '') === 'notfound'): ?>
        <div class="alert alert-warning">Không tìm thấy lớp học được yêu cầu.</div>
    <?php elseif (($_GET['error'] ?? '') === 'deletefailed'): ?>
        <div class="alert alert-danger">Xóa lớp thất bại. Vui lòng thử lại.</div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 15%">Mã lớp</th>
                            <th>Tên lớp</th>
                            <th>Ngành đào tạo</th>
                            <th class="text-center" style="width: 13%">Số sinh viên</th>
                            <th class="text-center" style="width: 19%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($classes)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Chưa có lớp học nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($classes as $item): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($item['class_code'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars($item['class_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($item['major_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-center"><span class="badge bg-info text-dark"><?= (int)$item['student_count'] ?></span></td>
                                <td class="text-center text-nowrap">
                                    <a class="btn btn-warning btn-sm" href="index.php?action=class-edit&id=<?= rawurlencode($item['class_code']) ?>">Sửa</a>
                                    <form method="POST" action="index.php?action=class-delete&id=<?= rawurlencode($item['class_code']) ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa lớp <?= htmlspecialchars($item['class_code'], ENT_QUOTES, 'UTF-8') ?>?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" <?= ((int)$item['student_count'] > 0) ? 'disabled title="Lớp đang có sinh viên"' : '' ?>>Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
