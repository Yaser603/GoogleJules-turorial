<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // === HANDLE SETTINGS UPDATE ===
    $settings = $_POST['settings'];

    try {
        $pdo->beginTransaction();

        // Update text-based settings
        foreach ($settings as $key => $value) {
            $sql = "UPDATE settings SET setting_value = :value WHERE setting_key = :key";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':value', $value);
            $stmt->bindParam(':key', $key);
            $stmt->execute();
        }

        // Handle file upload for school logo
        if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] == 0) {
            $target_dir = dirname(dirname(dirname(__FILE__))) . "/public/uploads/images/";
            $file_name = "logo_" . time() . "_" . basename($_FILES["school_logo"]["name"]);
            $target_file = $target_dir . $file_name;
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Check if image file is a actual image or fake image
            $check = getimagesize($_FILES["school_logo"]["tmp_name"]);
            if ($check === false) {
                throw new Exception("File is not an image.");
            }

            // Check file size (e.g., 5MB limit)
            if ($_FILES["school_logo"]["size"] > 5000000) {
                throw new Exception("Sorry, your file is too large.");
            }

            // Allow certain file formats
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                throw new Exception("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");
            }

            // Try to upload file
            if (move_uploaded_file($_FILES["school_logo"]["tmp_name"], $target_file)) {
                // Update database with new logo path
                $logo_path = "public/uploads/images/" . $file_name;
                $sql = "UPDATE settings SET setting_value = :value WHERE setting_key = 'school_logo'";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':value', $logo_path);
                $stmt->execute();
            } else {
                throw new Exception("Sorry, there was an error uploading your file.");
            }
        }

        $pdo->commit();
        redirect('app/views/admin/settings.php?success=Settings updated successfully');

    } catch (Exception $e) {
        $pdo->rollBack();
        redirect('app/views/admin/settings.php?error=' . urlencode($e->getMessage()));
    }
} else {
    redirect('app/views/admin/dashboard.php');
}
?>
