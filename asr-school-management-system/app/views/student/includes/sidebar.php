<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="<?php echo URLROOT; ?>/app/views/student/dashboard.php">
                    <i class="fas fa-tachometer-alt fa-fw me-2"></i>
                    داشبورد
                </a>
            </li>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>امور تحصیلی</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/student/view_marks.php">
                    <i class="fas fa-poll fa-fw me-2"></i>
                    مشاهده نمرات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/student/view_attendance.php">
                    <i class="fas fa-calendar-alt fa-fw me-2"></i>
                    مشاهده حاضری
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/student/view_timetable.php">
                    <i class="fas fa-clock fa-fw me-2"></i>
                    تقسیم اوقات درسی
                </a>
            </li>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>امور مالی</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/student/view_fees.php">
                    <i class="fas fa-file-invoice-dollar fa-fw me-2"></i>
                    وضعیت فیس
                </a>
            </li>
        </ul>
    </div>
</nav>
