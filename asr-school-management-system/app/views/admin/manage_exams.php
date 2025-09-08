<?php
require_once 'includes/header.php';

// Fetch all exams from the database
try {
    $stmt = $pdo->query("SELECT id, name, academic_year FROM exams ORDER BY academic_year DESC, name ASC");
    $exams = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $exams = [];
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت امتحانات</h1>
</div>

<div class="row">
    <!-- Add/Edit Exam Form -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 id="form-title">افزودن امتحان جدید</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/academic_handler.php" method="post">
                    <input type="hidden" name="action" id="form-action" value="add_exam">
                    <input type="hidden" name="exam_id" id="exam-id" value="">

                    <div class="mb-3">
                        <label for="name" class="form-label">نام امتحان (مثلا: امتحان سالانه):</label>
                        <input type="text" name="name" id="exam-name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="academic_year" class="form-label">سال تحصیلی (مثلا: 1403-1404):</label>
                        <input type="text" name="academic_year" id="exam-year" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary" id="form-submit-btn">ذخیره</button>
                    <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display: none;">انصراف</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Exam List Table -->
    <div class="col-md-8">
        <div class="table-responsive">
            <table class="table table-striped table-sm table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>نام امتحان</th>
                        <th>سال تحصیلی</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($exams) > 0): ?>
                        <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($exam->name); ?></td>
                                <td><?php echo htmlspecialchars($exam->academic_year); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-btn"
                                            data-id="<?php echo $exam->id; ?>"
                                            data-name="<?php echo htmlspecialchars($exam->name); ?>"
                                            data-year="<?php echo htmlspecialchars($exam->academic_year); ?>">
                                        <i class="fas fa-edit"></i> ویرایش
                                    </button>
                                    <a href="<?php echo URLROOT; ?>/app/controllers/academic_handler.php?action=delete_exam&id=<?php echo $exam->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('آیا از حذف این امتحان مطمئن هستید؟');">
                                        <i class="fas fa-trash"></i> حذف
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">هیچ امتحانی یافت نشد.</td>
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
    const examId = document.getElementById('exam-id');
    const examName = document.getElementById('exam-name');
    const examYear = document.getElementById('exam-year');
    const submitBtn = document.getElementById('form-submit-btn');
    const cancelBtn = document.getElementById('cancel-edit-btn');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            formTitle.textContent = 'ویرایش امتحان';
            formAction.value = 'edit_exam';
            examId.value = this.dataset.id;
            examName.value = this.dataset.name;
            examYear.value = this.dataset.year;
            submitBtn.textContent = 'به‌روزرسانی';
            cancelBtn.style.display = 'inline-block';
        });
    });

    cancelBtn.addEventListener('click', function() {
        formTitle.textContent = 'افزودن امتحان جدید';
        formAction.value = 'add_exam';
        examId.value = '';
        examName.value = '';
        examYear.value = '';
        submitBtn.textContent = 'ذخیره';
        cancelBtn.style.display = 'none';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
