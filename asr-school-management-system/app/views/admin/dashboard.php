<?php
require_once 'includes/header.php';

// Fetch counts for dashboard widgets
$count_students = $pdo->query('SELECT count(*) FROM students')->fetchColumn();
$count_teachers = $pdo->query('SELECT count(*) FROM teachers')->fetchColumn();
$count_classes = $pdo->query('SELECT count(*) FROM classes')->fetchColumn();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">داشبورد اصلی</h1>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">دانش‌آموزان</div>
            <div class="card-body">
                <h5 class="card-title">تعداد کل: <?php echo $count_students; ?></h5>
                <p class="card-text">مشاهده و مدیریت دانش‌آموزان.</p>
                <a href="<?php echo URLROOT; ?>/app/views/admin/manage_students.php" class="btn btn-light">مدیریت</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">معلمان</div>
            <div class="card-body">
                <h5 class="card-title">تعداد کل: <?php echo $count_teachers; ?></h5>
                <p class="card-text">مشاهده و مدیریت معلمان.</p>
                <a href="<?php echo URLROOT; ?>/app/views/admin/manage_users.php" class="btn btn-light">مدیریت</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">صنوف</div>
            <div class="card-body">
                <h5 class="card-title">تعداد کل: <?php echo $count_classes; ?></h5>
                <p class="card-text">مشاهده و مدیریت صنوف.</p>
                <a href="<?php echo URLROOT; ?>/app/views/admin/manage_classes.php" class="btn btn-light">مدیریت</a>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <h2>اعلانات اخیر</h2>
    <p>در این بخش اعلانات و رویدادهای مهم نمایش داده می‌شود.</p>
</div>

<?php require_once 'includes/footer.php'; ?>
