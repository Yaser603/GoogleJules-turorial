<?php
require_once 'includes/header.php';

// Fetch all classes from the database
try {
    $stmt = $pdo->query("SELECT id, name, numeric_name FROM classes ORDER BY numeric_name ASC");
    $classes = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $classes = [];
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت صنوف</h1>
</div>

<div class="row">
    <!-- Add/Edit Class Form -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 id="form-title">افزودن صنف جدید</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/academic_handler.php" method="post">
                    <input type="hidden" name="action" id="form-action" value="add_class">
                    <input type="hidden" name="class_id" id="class-id" value="">

                    <div class="mb-3">
                        <label for="name" class="form-label">نام صنف (مثلا: صنف اول):</label>
                        <input type="text" name="name" id="class-name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="numeric_name" class="form-label">شماره صنف (مثلا: 1):</label>
                        <input type="number" name="numeric_name" id="class-numeric-name" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary" id="form-submit-btn">ذخیره</button>
                    <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display: none;">انصراف</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Class List Table -->
    <div class="col-md-8">
        <div class="table-responsive">
            <table class="table table-striped table-sm table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">نام صنف</th>
                        <th scope="col">شماره صنف</th>
                        <th scope="col">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($classes) > 0): ?>
                        <?php foreach ($classes as $index => $class): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($class->name); ?></td>
                                <td><?php echo htmlspecialchars($class->numeric_name); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-btn"
                                            data-id="<?php echo $class->id; ?>"
                                            data-name="<?php echo htmlspecialchars($class->name); ?>"
                                            data-numeric="<?php echo htmlspecialchars($class->numeric_name); ?>">
                                        <i class="fas fa-edit"></i> ویرایش
                                    </button>
                                    <a href="<?php echo URLROOT; ?>/app/controllers/academic_handler.php?action=delete_class&id=<?php echo $class->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('آیا از حذف این صنف مطمئن هستید؟');">
                                        <i class="fas fa-trash"></i> حذف
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">هیچ صنفی یافت نشد.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.edit-btn');
    const formTitle = document.getElementById('form-title');
    const formAction = document.getElementById('form-action');
    const classId = document.getElementById('class-id');
    const className = document.getElementById('class-name');
    const classNumericName = document.getElementById('class-numeric-name');
    const submitBtn = document.getElementById('form-submit-btn');
    const cancelBtn = document.getElementById('cancel-edit-btn');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Get data from button
            const id = this.dataset.id;
            const name = this.dataset.name;
            const numeric = this.dataset.numeric;

            // Populate form
            formTitle.textContent = 'ویرایش صنف';
            formAction.value = 'edit_class';
            classId.value = id;
            className.value = name;
            classNumericName.value = numeric;
            submitBtn.textContent = 'به‌روزرسانی';
            cancelBtn.style.display = 'inline-block';

            // Scroll to form
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    cancelBtn.addEventListener('click', function() {
        // Reset form
        formTitle.textContent = 'افزودن صنف جدید';
        formAction.value = 'add_class';
        classId.value = '';
        className.value = '';
        classNumericName.value = '';
        submitBtn.textContent = 'ذخیره';
        cancelBtn.style.display = 'none';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
