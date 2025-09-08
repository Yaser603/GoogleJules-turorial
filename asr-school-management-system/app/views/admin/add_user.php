<?php require_once 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">افزودن کاربر جدید</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/user_handler.php" method="post">
                    <input type="hidden" name="action" value="add_user">

                    <div class="mb-3">
                        <label for="full_name" class="form-label">نام کامل:</label>
                        <input type="text" name="full_name" id="full_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">نام کاربری:</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">رمز عبور:</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">نقش:</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="admin">مدیر</option>
                            <option value="teacher">معلم</option>
                            <option value="student">دانش‌آموز</option>
                            <option value="parent">والدین</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">ذخیره کاربر</button>
                    <a href="<?php echo URLROOT; ?>/app/views/admin/manage_users.php" class="btn btn-secondary">انصراف</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
