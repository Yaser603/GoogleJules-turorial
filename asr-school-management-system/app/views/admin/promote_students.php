<?php
require_once 'includes/header.php';

// Fetch classes for the dropdowns
$stmt_classes = $pdo->query("SELECT id, name, numeric_name FROM classes ORDER BY numeric_name ASC");
$classes = $stmt_classes->fetchAll(PDO::FETCH_OBJ);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ارتقاء دانش‌آموزان</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>ارتقاء دسته‌جمعی دانش‌آموزان</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/student_handler.php" method="post" onsubmit="return confirm('آیا از ارتقاء تمام دانش‌آموزان این صنف مطمئن هستید؟ این عملیات غیرقابل بازگشت است.');">
                    <input type="hidden" name="action" value="promote_students">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="from_class_id" class="form-label">از صنف:</label>
                            <select name="from_class_id" id="from_class_id" class="form-select" required>
                                <option value="">-- انتخاب صنف فعلی --</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class->id; ?>"><?php echo htmlspecialchars($class->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="to_class_id" class="form-label">به صنف:</label>
                            <select name="to_class_id" id="to_class_id" class="form-select" required>
                                <option value="">-- انتخاب صنف جدید --</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class->id; ?>"><?php echo htmlspecialchars($class->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <strong>توجه:</strong> با کلیک بر روی دکمه ارتقاء، تمام دانش‌آموزان "صنف مبدأ" به "صنف مقصد" منتقل خواهند شد.
                    </div>

                    <button type="submit" class="btn btn-primary">ارتقاء دانش‌آموزان</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
