<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="<?php echo URLROOT; ?>/app/views/admin/dashboard.php">
                    <i class="fas fa-tachometer-alt fa-fw me-2"></i>
                    داشبورد
                </a>
            </li>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>مدیریت کاربران</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/manage_users.php">
                    <i class="fas fa-users fa-fw me-2"></i>
                    لیست کاربران
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/add_user.php">
                    <i class="fas fa-user-plus fa-fw me-2"></i>
                    افزودن کاربر جدید
                </a>
            </li>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>مدیریت دانش‌آموزان</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/manage_students.php">
                    <i class="fas fa-user-graduate fa-fw me-2"></i>
                    لیست دانش‌آموزان
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/add_student.php">
                    <i class="fas fa-user-plus fa-fw me-2"></i>
                    ثبت‌نام جدید
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/promote_students.php">
                    <i class="fas fa-arrow-up fa-fw me-2"></i>
                    ارتقاء دانش‌آموزان
                </a>
            </li>
             <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>مدیریت آکادمیک</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/manage_classes.php">
                    <i class="fas fa-school fa-fw me-2"></i>
                    مدیریت صنوف
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/manage_subjects.php">
                    <i class="fas fa-book fa-fw me-2"></i>
                    مدیریت مضامین
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/assign_subject.php">
                    <i class="fas fa-chalkboard-teacher fa-fw me-2"></i>
                    تخصیص معلم به مضمون
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/manage_exams.php">
                    <i class="fas fa-list-alt fa-fw me-2"></i>
                    مدیریت امتحانات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/manage_timetable.php">
                    <i class="fas fa-calendar-alt fa-fw me-2"></i>
                    مدیریت تقسیم اوقات
                </a>
            </li>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>مدیریت مالی</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/manage_fees.php">
                    <i class="fas fa-dollar-sign fa-fw me-2"></i>
                    مدیریت فیس
                </a>
            </li>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>تنظیمات</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/admin/settings.php">
                    <i class="fas fa-cog fa-fw me-2"></i>
                    تنظیمات سیستم
                </a>
            </li>
        </ul>
    </div>
</nav>
