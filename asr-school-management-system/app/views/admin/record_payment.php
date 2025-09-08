<?php
require_once 'includes/header.php';

// Fetch all students to populate the dropdown
$stmt_students = $pdo->query("SELECT id, first_name, last_name FROM students ORDER BY first_name, last_name ASC");
$students = $stmt_students->fetchAll(PDO::FETCH_OBJ);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ثبت پرداخت جدید</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/fee_handler.php" method="post">
                    <input type="hidden" name="action" value="record_payment">

                    <div class="mb-3">
                        <label for="student_id" class="form-label">دانش‌آموز:</label>
                        <select name="student_id" id="student_id" class="form-select" required>
                            <option value="">-- انتخاب دانش‌آموز --</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student->id; ?>">
                                    <?php echo htmlspecialchars($student->first_name . ' ' . $student->last_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">مبلغ پرداخت شده:</label>
                        <input type="number" name="amount" id="amount" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="payment_date" class="form-label">تاریخ پرداخت:</label>
                        <input type="date" name="payment_date" id="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">وضعیت پرداخت:</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="Paid">پرداخت کامل</option>
                            <option value="Partially Paid">پرداخت قسطی</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">ثبت پرداخت</button>
                    <a href="<?php echo URLROOT; ?>/app/views/admin/manage_fees.php" class="btn btn-secondary">انصراف</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
