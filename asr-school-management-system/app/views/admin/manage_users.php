<?php
require_once 'includes/header.php';

// Fetch users from the database
try {
    $stmt = $pdo->query("SELECT id, username, full_name, role, created_at, is_active FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $users = []; // Initialize as empty array on error
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت کاربران</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo URLROOT; ?>/app/views/admin/add_user.php" class="btn btn-sm btn-outline-success">
            <i class="fas fa-user-plus me-2"></i>
            افزودن کاربر جدید
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm table-bordered">
        <thead class="table-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col">نام کاربری</th>
                <th scope="col">نام کامل</th>
                <th scope="col">نقش</th>
                <th scope="col">تاریخ ثبت</th>
                <th scope="col">وضعیت</th>
                <th scope="col">عملیات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) > 0): ?>
                <?php foreach ($users as $index => $user): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($user->username); ?></td>
                        <td><?php echo htmlspecialchars($user->full_name); ?></td>
                        <td><?php echo htmlspecialchars($user->role); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($user->created_at)); ?></td>
                        <td>
                            <?php if ($user->is_active): ?>
                                <span class="badge bg-success">فعال</span>
                            <?php else: ?>
                                <span class="badge bg-danger">غیرفعال</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo URLROOT; ?>/app/views/admin/edit_user.php?id=<?php echo $user->id; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> ویرایش
                            </a>
                            <a href="<?php echo URLROOT; ?>/app/controllers/user_handler.php?action=delete_user&id=<?php echo $user->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('آیا از حذف این کاربر مطمئن هستید؟');">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">هیچ کاربری یافت نشد.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
