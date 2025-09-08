<?php
require_once 'includes/header.php';

// Check for user ID in URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect if ID is not provided or invalid
    redirect('app/views/admin/manage_users.php?error=Invalid user ID');
    exit;
}

$user_id = $_GET['id'];

// Fetch user data
try {
    $stmt = $pdo->prepare("SELECT id, username, full_name, role FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$user) {
        redirect('app/views/admin/manage_users.php?error=User not found');
        exit;
    }
} catch (PDOException $e) {
    redirect('app/views/admin/manage_users.php?error=Database error');
    exit;
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ویرایش کاربر: <?php echo htmlspecialchars($user->full_name); ?></h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/user_handler.php" method="post">
                    <input type="hidden" name="action" value="edit_user">
                    <input type="hidden" name="user_id" value="<?php echo $user->id; ?>">

                    <div class="mb-3">
                        <label for="full_name" class="form-label">نام کامل:</label>
                        <input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo htmlspecialchars($user->full_name); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">نام کاربری:</label>
                        <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($user->username); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">رمز عبور جدید (اختیاری):</label>
                        <input type="password" name="password" id="password" class="form-control">
                        <small class="form-text text-muted">برای تغییر رمز عبور، مقدار جدید را وارد کنید. در غیر این صورت، این فیلد را خالی بگذارید.</small>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">نقش:</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="admin" <?php echo ($user->role == 'admin') ? 'selected' : ''; ?>>مدیر</option>
                            <option value="teacher" <?php echo ($user->role == 'teacher') ? 'selected' : ''; ?>>معلم</option>
                            <option value="student" <?php echo ($user->role == 'student') ? 'selected' : ''; ?>>دانش‌آموز</option>
                            <option value="parent" <?php echo ($user->role == 'parent') ? 'selected' : ''; ?>>والدین</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">به‌روزرسانی کاربر</button>
                    <a href="<?php echo URLROOT; ?>/app/views/admin/manage_users.php" class="btn btn-secondary">انصراف</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
