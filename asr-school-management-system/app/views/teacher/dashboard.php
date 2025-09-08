<?php require_once 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">داشبورد معلم</h1>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">خوش آمدید، <?php echo $_SESSION['user_full_name']; ?>!</h5>
                <p class="card-text">
                    از طریق منوی سمت راست می‌توانید به بخش‌های مختلف مانند مدیریت حاضری و ورود نمرات دسترسی پیدا کنید.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
