<?php
require_once 'includes/header.php';

// Fetch all subjects from the database
try {
    $stmt = $pdo->query("SELECT id, name, code FROM subjects ORDER BY name ASC");
    $subjects = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $subjects = [];
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت مضامین درسی</h1>
</div>

<div class="row">
    <!-- Add/Edit Subject Form -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 id="form-title">افزودن مضمون جدید</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/academic_handler.php" method="post">
                    <input type="hidden" name="action" id="form-action" value="add_subject">
                    <input type="hidden" name="subject_id" id="subject-id" value="">

                    <div class="mb-3">
                        <label for="name" class="form-label">نام مضمون (مثلا: ریاضی):</label>
                        <input type="text" name="name" id="subject-name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="code" class="form-label">کد مضمون (مثلا: MATH101):</label>
                        <input type="text" name="code" id="subject-code" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary" id="form-submit-btn">ذخیره</button>
                    <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display: none;">انصراف</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Subject List Table -->
    <div class="col-md-8">
        <div class="table-responsive">
            <table class="table table-striped table-sm table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">نام مضمون</th>
                        <th scope="col">کد مضمون</th>
                        <th scope="col">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($subjects) > 0): ?>
                        <?php foreach ($subjects as $index => $subject): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($subject->name); ?></td>
                                <td><?php echo htmlspecialchars($subject->code); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-btn"
                                            data-id="<?php echo $subject->id; ?>"
                                            data-name="<?php echo htmlspecialchars($subject->name); ?>"
                                            data-code="<?php echo htmlspecialchars($subject->code); ?>">
                                        <i class="fas fa-edit"></i> ویرایش
                                    </button>
                                    <a href="<?php echo URLROOT; ?>/app/controllers/academic_handler.php?action=delete_subject&id=<?php echo $subject->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('آیا از حذف این مضمون مطمئن هستید؟');">
                                        <i class="fas fa-trash"></i> حذف
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">هیچ مضمونی یافت نشد.</td>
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
    const subjectId = document.getElementById('subject-id');
    const subjectName = document.getElementById('subject-name');
    const subjectCode = document.getElementById('subject-code');
    const submitBtn = document.getElementById('form-submit-btn');
    const cancelBtn = document.getElementById('cancel-edit-btn');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const code = this.dataset.code;

            formTitle.textContent = 'ویرایش مضمون';
            formAction.value = 'edit_subject';
            subjectId.value = id;
            subjectName.value = name;
            subjectCode.value = code;
            submitBtn.textContent = 'به‌روزرسانی';
            cancelBtn.style.display = 'inline-block';

            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    cancelBtn.addEventListener('click', function() {
        formTitle.textContent = 'افزودن مضمون جدید';
        formAction.value = 'add_subject';
        subjectId.value = '';
        subjectName.value = '';
        subjectCode.value = '';
        submitBtn.textContent = 'ذخیره';
        cancelBtn.style.display = 'none';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
