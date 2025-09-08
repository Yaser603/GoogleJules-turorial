<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'record_payment') {
    $student_id = filter_input(INPUT_POST, 'student_id', FILTER_SANITIZE_NUMBER_INT);
    $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $payment_date = filter_input(INPUT_POST, 'payment_date', FILTER_SANITIZE_STRING);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

    if (empty($student_id) || empty($amount) || empty($payment_date) || empty($status)) {
        redirect('app/views/admin/record_payment.php?error=All fields are required');
        exit;
    }

    try {
        // In a real system, you'd also have a `due_date` and maybe link this to a specific invoice.
        // For now, we just record a payment transaction.
        $sql = "INSERT INTO fees (student_id, amount, payment_date, status, due_date) VALUES (:student_id, :amount, :payment_date, :status, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'student_id' => $student_id,
            'amount' => $amount,
            'payment_date' => $payment_date,
            'status' => $status
        ]);

        // Fetch the class_id of the student to redirect back to the correct view
        $stmt_class = $pdo->prepare("SELECT class_id FROM students WHERE id = :student_id");
        $stmt_class->execute(['student_id' => $student_id]);
        $student_class = $stmt_class->fetch(PDO::FETCH_OBJ);
        $class_id_param = $student_class ? '&class_id=' . $student_class->class_id : '';

        redirect('app/views/admin/manage_fees.php?success=Payment recorded successfully' . $class_id_param);

    } catch (PDOException $e) {
        redirect('app/views/admin/record_payment.php?error=Database error: ' . $e->getMessage());
    }

} else {
    redirect('app/views/admin/dashboard.php');
}
?>
