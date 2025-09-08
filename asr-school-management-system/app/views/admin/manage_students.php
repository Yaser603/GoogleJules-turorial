<?php
require_once 'includes/header.php';

// Fetch all students with their class and parent info
try {
    $stmt = $pdo->query("
        SELECT
            s.id, s.admission_no, s.first_name, s.last_name,
            c.name as class_name,
            p.father_name
        FROM students s
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN parents p ON s.parent_id = p.id
        ORDER BY s.first_name, s.last_name
    ");
    $students = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $students = [];
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت دانش‌آموزان</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo URLROOT; ?>/app/views/admin/add_student.php" class="btn btn-sm btn-outline-success">
            <i class="fas fa-user-plus me-2"></i>
            ثبت‌نام دانش‌آموز جدید
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm table-bordered">
        <thead class="table-dark">
            <tr>
                <th scope="col">شماره پذیرش</th>
                <th scope="col">نام کامل</th>
                <th scope="col">صنف</th>
                <th scope="col">نام پدر</th>
                <th scope="col">عملیات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student->admission_no); ?></td>
                        <td><?php echo htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></td>
                        <td><?php echo htmlspecialchars($student->class_name ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($student->father_name ?? 'N/A'); ?></td>
                        <td>
                            <a href="#" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> ویرایش
                            </a>
                            <a href="#" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> مشاهده پروفایل
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">هیچ دانش‌آموزی یافت نشد.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
