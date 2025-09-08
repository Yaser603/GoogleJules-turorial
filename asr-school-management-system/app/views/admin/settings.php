<?php
require_once 'includes/header.php';

// Fetch all settings from the database
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    $settings_array = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $settings_array = [];
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">تنظیمات سیستم</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/app/controllers/settings_handler.php" method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="school_name" class="form-label">نام مکتب:</label>
                        <input type="text" name="settings[school_name]" id="school_name" class="form-control"
                               value="<?php echo htmlspecialchars($settings_array['school_name'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="current_academic_year" class="form-label">سال تحصیلی فعلی:</label>
                        <input type="text" name="settings[current_academic_year]" id="current_academic_year" class="form-control"
                               value="<?php echo htmlspecialchars($settings_array['current_academic_year'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="school_logo" class="form-label">لوگوی مکتب:</label>
                        <input type="file" name="school_logo" id="school_logo" class="form-control">
                        <small class="form-text text-muted">برای تغییر لوگو، فایل جدید را انتخاب کنید. در غیر این صورت، این فیلد را خالی بگذارید.</small>
                        <?php if (!empty($settings_array['school_logo'])): ?>
                            <div class="mt-2">
                                <img src="<?php echo URLROOT . '/' . htmlspecialchars($settings_array['school_logo']); ?>" alt="School Logo" style="max-height: 100px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
