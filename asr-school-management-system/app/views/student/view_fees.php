<?php
// This view can be accessed by both students and parents.
$is_parent_view = isset($_GET['student_id']);

if ($is_parent_view) {
    require_once dirname(__FILE__) . '/../parent/includes/header.php';
} else {
    require_once 'includes/header.php';
}

// Determine the student ID
$student_id = 0;
if ($is_parent_view) {
    $student_id = $_GET['student_id'];
} else {
    $student_user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $student_user_id]);
    $student = $stmt->fetch(PDO::FETCH_OBJ);
    $student_id = $student ? $student->id : 0;
}

// --- Fee Logic ---
$fee_history = [];
$total_paid = 0;
// Again, assuming a simple fixed fee for demonstration
$total_due = 10000;

if ($student_id) {
    // Fetch fee payment history for this student
    $stmt_fees = $pdo->prepare("SELECT amount, payment_date, status FROM fees WHERE student_id = :student_id ORDER BY payment_date DESC");
    $stmt_fees->execute(['student_id' => $student_id]);
    $fee_history = $stmt_fees->fetchAll(PDO::FETCH_OBJ);

    // Calculate total paid
    foreach($fee_history as $fee) {
        $total_paid += $fee->amount;
    }
}
$balance = $total_due - $total_paid;
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">وضعیت فیس و پرداخت‌ها</h1>
</div>

<!-- Fee Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5 class="card-title">فیس کل</h5>
                <p class="card-text fs-4"><?php echo number_format($total_due); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">مجموع پرداخت شده</h5>
                <p class="card-text fs-4"><?php echo number_format($total_paid); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white <?php echo ($balance > 0) ? 'bg-danger' : 'bg-primary'; ?>">
            <div class="card-body">
                <h5 class="card-title">باقیمانده</h5>
                <p class="card-text fs-4"><?php echo number_format($balance); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Payment History -->
<div class="card">
    <div class="card-header">تاریخچه پرداخت‌ها</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>تاریخ پرداخت</th>
                        <th>مبلغ</th>
                        <th>وضعیت</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fee_history)): ?>
                        <tr>
                            <td colspan="3" class="text-center">هیچ پرداختی ثبت نشده است.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($fee_history as $fee): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fee->payment_date); ?></td>
                                <td><?php echo number_format($fee->amount); ?></td>
                                <td><?php echo htmlspecialchars($fee->status); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
