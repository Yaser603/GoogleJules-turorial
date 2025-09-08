<?php
require_once 'includes/header.php';

// Fetch classes for the dropdown
$stmt_classes = $pdo->query("SELECT id, name FROM classes ORDER BY numeric_name ASC");
$classes = $stmt_classes->fetchAll(PDO::FETCH_OBJ);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ثبت‌نام دانش‌آموز جدید</h1>
</div>

<form action="<?php echo URLROOT; ?>/app/controllers/student_handler.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add_student">

    <!-- Student Details -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>مشخصات دانش‌آموز</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="first_name" class="form-label">نام:</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="last_name" class="form-label">تخلص:</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="admission_no" class="form-label">شماره پذیرش:</label>
                    <input type="text" name="admission_no" id="admission_no" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="class_id" class="form-label">صنف:</label>
                    <select name="class_id" id="class_id" class="form-select" required>
                        <option value="">-- انتخاب صنف --</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class->id; ?>"><?php echo htmlspecialchars($class->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="dob" class="form-label">تاریخ تولد:</label>
                    <input type="date" name="dob" id="dob" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="gender" class="form-label">جنسیت:</label>
                    <select name="gender" id="gender" class="form-select">
                        <option value="Male">ذکور</option>
                        <option value="Female">اناث</option>
                    </select>
                </div>
                <div class="col-md-8 mb-3">
                    <label for="address" class="form-label">آدرس:</label>
                    <input type="text" name="address" id="address" class="form-control">
                </div>
                 <div class="col-md-4 mb-3">
                    <label for="photo" class="form-label">عکس:</label>
                    <input type="file" name="photo" id="photo" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Parent Details -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>مشخصات والدین</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="father_name" class="form-label">نام پدر:</label>
                    <input type="text" name="father_name" id="father_name" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="father_phone" class="form-label">شماره تماس پدر:</label>
                    <input type="text" name="father_phone" id="father_phone" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mother_name" class="form-label">نام مادر:</label>
                    <input type="text" name="mother_name" id="mother_name" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mother_phone" class="form-label">شماره تماس مادر:</label>
                    <input type="text" name="mother_phone" id="mother_phone" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Login Account Details -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>مشخصات حساب کاربری (برای ورود به سیستم)</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">نام کاربری دانش‌آموز:</label>
                    <input type="text" name="student_username" id="student_username" class="form-control" required>
                    <small>این نام کاربری برای ورود دانش‌آموز به پنل خود استفاده می‌شود.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">رمز عبور دانش‌آموز:</label>
                    <input type="password" name="student_password" id="student_password" class="form-control" required>
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">نام کاربری والدین:</label>
                    <input type="text" name="parent_username" id="parent_username" class="form-control">
                     <small>اگر والدین حساب کاربری ندارند، یک نام کاربری جدید وارد کنید. در غیر این صورت، خالی بگذارید.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">رمز عبور والدین:</label>
                    <input type="password" name="parent_password" id="parent_password" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">ثبت‌نام دانش‌آموز</button>
    <a href="<?php echo URLROOT; ?>/app/views/admin/manage_students.php" class="btn btn-secondary">انصراف</a>
</form>

<?php require_once 'includes/footer.php'; ?>
