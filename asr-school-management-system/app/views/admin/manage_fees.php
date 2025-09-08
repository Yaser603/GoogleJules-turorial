<?php
require_once 'includes/header.php';

// Fetch all classes
$stmt_classes = $pdo->query("SELECT id, name FROM classes ORDER BY name ASC");
$classes = $stmt_classes->fetchAll(PDO::FETCH_OBJ);

$selected_class_id = $_GET['class_id'] ?? null;
$students_fees = [];

if ($selected_class_id) {
    // For this example, let's assume a simple, fixed fee per class.
    // A more complex system would have a `fee_structures` table.
    $class_fee_amount = 10000; // Example fee amount

    // Fetch students and their total paid fees
    $stmt_students = $pdo->prepare("
        SELECT
            s.id, s.first_name, s.last_name,
            (SELECT SUM(amount) FROM fees WHERE student_id = s.id) as total_paid
        FROM students s
        WHERE s.class_id = :class_id
        ORDER BY s.first_name, s.last_name
    ");
    $stmt_students->execute(['class_id' => $selected_class_id]);
    $students_fees = $stmt_students->fetchAll(PDO::FETCH_OBJ);
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت مالی و فیس</h1>
</div>

<!-- Class Selection -->
<div class="card mb-4">
    <div class="card-header">انتخاب صنف برای مشاهده وضعیت فیس</div>
    <div class="card-body">
        <form method="get" action="">
            <div class="row">
                <div class="col-md-6">
                    <label for="class_id" class="form-label">صنف:</label>
                    <select name="class_id" id="class_id" class="form-select" required onchange="this.form.submit()">
                        <option value="">-- انتخاب کنید --</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class->id; ?>" <?php echo ($selected_class_id == $class->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Fee Status Table -->
<?php if ($selected_class_id): ?>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>وضعیت فیس دانش‌آموزان</span>
        <a href="<?php echo URLROOT; ?>/app/views/admin/record_payment.php" class="btn btn-sm btn-success">
            <i class="fas fa-plus me-2"></i>ثبت پرداخت جدید
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>نام دانش‌آموز</th>
                        <th>فیس کل</th>
                        <th>پرداخت شده</th>
                        <th>باقیمانده</th>
                        <th>وضعیت</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students_fees as $student):
                        $total_paid = $student->total_paid ?? 0;
                        $balance = $class_fee_amount - $total_paid;
                        $status = ($balance <= 0) ? 'بی‌باق' : (($total_paid > 0) ? 'قسطی' : 'بدهکار');
                        $status_class = ($balance <= 0) ? 'success' : (($total_paid > 0) ? 'warning' : 'danger');
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></td>
                        <td><?php echo number_format($class_fee_amount); ?></td>
                        <td><?php echo number_format($total_paid); ?></td>
                        <td><?php echo number_format($balance); ?></td>
                        <td><span class="badge bg-<?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
