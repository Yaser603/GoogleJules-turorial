<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="<?php echo URLROOT; ?>/app/views/teacher/dashboard.php">
                    <i class="fas fa-tachometer-alt fa-fw me-2"></i>
                    داشبورد
                </a>
            </li>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>امور آکادمیک</span>
            </h6>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/teacher/manage_attendance.php">
                    <i class="fas fa-calendar-check fa-fw me-2"></i>
                    مدیریت حاضری
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/teacher/manage_marks.php">
                    <i class="fas fa-marker fa-fw me-2"></i>
                    ورود نمرات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-tasks fa-fw me-2"></i>
                    مدیریت امتحانات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URLROOT; ?>/app/views/teacher/view_timetable.php">
                    <i class="fas fa-clock fa-fw me-2"></i>
                    مشاهده تقسیم اوقات
                </a>
            </li>
        </ul>
    </div>
</nav>
