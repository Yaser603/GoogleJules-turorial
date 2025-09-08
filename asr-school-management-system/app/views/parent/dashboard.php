<?php
require_once 'includes/header.php';

// Get parent ID from session
$parent_user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id FROM parents WHERE user_id = :user_id");
$stmt->execute(['user_id' => $parent_user_id]);
$parent = $stmt->fetch(PDO::FETCH_OBJ);
$parent_id = $parent ? $parent->id : 0;

// Fetch children of this parent
$stmt_children = $pdo->prepare("
    SELECT s.id, s.first_name, s.last_name, s.photo, c.name as class_name
    FROM students s
    LEFT JOIN classes c ON s.class_id = c.id
    WHERE s.parent_id = :parent_id
");
$stmt_children->execute(['parent_id' => $parent_id]);
$children = $stmt_children->fetchAll(PDO::FETCH_OBJ);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">فرزندان من</h1>
</div>

<div class="row">
    <?php if (empty($children)): ?>
        <div class="alert alert-info">هیچ فرزندی برای شما ثبت نشده است.</div>
    <?php else: ?>
        <?php foreach ($children as $child): ?>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body text-center">
                        <img src="<?php echo URLROOT . '/' . ($child->photo ?: 'public/uploads/images/default_avatar.png'); ?>"
                             class="rounded-circle mb-3" alt="Student Photo" style="width: 100px; height: 100px; object-fit: cover;">
                        <h5 class="card-title"><?php echo htmlspecialchars($child->first_name . ' ' . $child->last_name); ?></h5>
                        <p class="card-text">
                            <strong>صنف:</strong> <?php echo htmlspecialchars($child->class_name ?? 'N/A'); ?>
                        </p>
                        <a href="<?php echo URLROOT; ?>/app/views/parent/view_child.php?student_id=<?php echo $child->id; ?>" class="btn btn-primary">
                            مشاهده جزئیات
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
