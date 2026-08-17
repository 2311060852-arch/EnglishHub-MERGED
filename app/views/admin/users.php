<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php'; ?>
<?php if (!empty($data['flash'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($data['flash']) ?></div>
<?php endif; ?>
<div class="admin-table-card">
  <div class="card-head">Danh sách người dùng (Admin / Học viên)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Họ tên</th><th>Role</th><th>Level</th><th>Đổi quyền</th></tr>
      </thead>
      <tbody>
      <?php foreach (($data['users'] ?? []) as $u): ?>
        <tr>
          <td><?= (int)$u['id'] ?></td>
          <td><?= htmlspecialchars($u['username'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['full_name'] ?? '') ?></td>
          <td><span class="badge bg-<?= ($u['role']??'')==='admin'?'danger':'secondary' ?>"><?= htmlspecialchars($u['role']??'') ?></span></td>
          <td><?= htmlspecialchars($u['level'] ?? '—') ?></td>
          <td>
            <?php if ((int)$u['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
            <form method="post" class="d-flex gap-1 align-items-center">
              <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
              <select name="role" class="form-select form-select-sm" style="width:auto">
                <option value="student" <?= ($u['role']??'')==='student'?'selected':'' ?>>student</option>
                <option value="admin" <?= ($u['role']??'')==='admin'?'selected':'' ?>>admin</option>
              </select>
              <button class="btn btn-sm btn-outline-primary">Lưu</button>
            </form>
            <?php else: ?>
              <span class="text-muted small">Bạn</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
