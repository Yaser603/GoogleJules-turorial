<?php require_once 'includes/header.php'; ?>

<div class="login-container">
    <div class="col-md-4 mx-auto">
        <div class="card">
            <div class="card-header text-center">
                <h3><?php echo SITENAME; ?></h3>
                <p>لطفا برای ورود اطلاعات خود را وارد کنید</p>
            </div>
            <div class="card-body">
                <?php
                if (isset($_GET['error'])) {
                    echo '<div class="alert alert-danger">' . htmlspecialchars($_GET['error']) . '</div>';
                }
                ?>
                <form action="<?php echo URLROOT; ?>/public/login_handler.php" method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label">نام کاربری:</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">رمز عبور:</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">ورود</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center">
                <a href="#">رمز عبور خود را فراموش کرده‌اید؟</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
