<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errors = [];
$form_data = [];

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM matrimonial_biodata WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$biodata = $result->fetch_assoc();
$stmt->close();

if (!$biodata) {
    die("Record not found.");
}

// Process update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate inputs
    $form_data['full_name'] = trim($_POST['full_name'] ?? '');
    $form_data['dob'] = $_POST['dob'] ?? '';
    $form_data['gender'] = $_POST['gender'] ?? '';
    $form_data['religion'] = $_POST['religion'] ?? '';
    $form_data['education'] = $_POST['education'] ?? '';
    $form_data['profession'] = trim($_POST['profession'] ?? '');
    $form_data['email'] = trim($_POST['email'] ?? '');
    $form_data['phone'] = trim($_POST['phone'] ?? '');
    $form_data['address'] = trim($_POST['address'] ?? '');

    // Validation rules
    if (empty($form_data['full_name'])) {
        $errors['fullName'] = 'Full name is required.';
    } elseif (strlen($form_data['full_name']) < 2) {
        $errors['fullName'] = 'Name must be at least 2 characters.';
    }

    if (empty($form_data['dob'])) {
        $errors['dob'] = 'Date of birth is required.';
    } else {
        $birthDate = new DateTime($form_data['dob']);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        if ($age < 18) {
            $errors['dob'] = 'You must be at least 18 years old.';
        }
    }

    if (empty($form_data['gender'])) {
        $errors['gender'] = 'Please select your gender.';
    }

    if (empty($form_data['religion'])) {
        $errors['religion'] = 'Please select your religion.';
    }

    if (empty($form_data['education'])) {
        $errors['education'] = 'Please select your education.';
    }

    if (empty($form_data['profession'])) {
        $errors['profession'] = 'Profession is required.';
    }

    if (empty($form_data['email'])) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (empty($form_data['phone'])) {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^[6-9]\d{9}$/', $form_data['phone'])) {
        $errors['phone'] = 'Enter a valid 10-digit Indian mobile number.';
    }

    // Handle photo upload
    $photo_name = $biodata['photo']; // keep existing by default
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['photo'];
        $file_type = $file['type'];
        $file_size = $file['size'];
        $file_tmp = $file['tmp_name'];

        if (!in_array($file_type, $GLOBALS['allowed_types'])) {
            $errors['photo'] = 'Only JPG, PNG, GIF, or WEBP images are allowed.';
        } elseif ($file_size > $GLOBALS['max_size']) {
            $errors['photo'] = 'File size must be less than 2MB.';
        } else {
            // Delete old photo if exists
            if ($biodata['photo'] && file_exists(UPLOAD_DIR . $biodata['photo'])) {
                unlink(UPLOAD_DIR . $biodata['photo']);
            }
            // Upload new photo
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $photo_name = 'photo_' . time() . '_' . uniqid() . '.' . $ext;
            $destination = UPLOAD_DIR . $photo_name;
            if (!move_uploaded_file($file_tmp, $destination)) {
                $errors['photo'] = 'Failed to upload image.';
                $photo_name = $biodata['photo']; // revert
            }
        }
    }

    // Remove photo if checkbox is checked
    if (isset($_POST['remove_photo']) && $_POST['remove_photo'] == '1') {
        if ($biodata['photo'] && file_exists(UPLOAD_DIR . $biodata['photo'])) {
            unlink(UPLOAD_DIR . $biodata['photo']);
        }
        $photo_name = null;
    }

    // If no errors, update database
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE matrimonial_biodata SET full_name=?, dob=?, gender=?, religion=?, education=?, profession=?, email=?, phone=?, address=?, photo=? WHERE id=?");
        $stmt->bind_param("ssssssssssi", 
            $form_data['full_name'], 
            $form_data['dob'], 
            $form_data['gender'], 
            $form_data['religion'], 
            $form_data['education'], 
            $form_data['profession'], 
            $form_data['email'], 
            $form_data['phone'], 
            $form_data['address'], 
            $photo_name,
            $id
        );

        if ($stmt->execute()) {
            header("Location: index.php?msg=updated");
            exit;
        } else {
            $errors['database'] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
} else {
    // Populate form with existing data
    $form_data = $biodata;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Biodata - Matrimonial CRUD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>🌸 Edit Biodata</h1>
        <p>Update your profile information</p>
    </header>

    <div class="card">
        <div class="card-header">
            <h2>Edit Profile</h2>
        </div>
        <div class="card-body">
            <form id="biodataForm" method="POST" action="edit.php?id=<?= $id ?>" enctype="multipart/form-data" novalidate>
                <div class="form-grid">
                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="fullName">Full Name <span class="required">*</span></label>
                        <input type="text" id="fullName" name="full_name" placeholder="e.g. Tanzid Ahmed" value="<?= htmlspecialchars($form_data['full_name'] ?? '') ?>">
                        <div class="error" id="error-fullName"><?= $errors['fullName'] ?? '' ?></div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="dob">Date of Birth <span class="required">*</span></label>
                        <input type="date" id="dob" name="dob" value="<?= htmlspecialchars($form_data['dob'] ?? '') ?>">
                        <div class="error" id="error-dob"><?= $errors['dob'] ?? '' ?></div>
                    </div>

                    <!-- Gender -->
                    <div class="form-group full-width">
                        <label>Gender <span class="required">*</span></label>
                        <div class="radio-group">
                            <label><input type="radio" name="gender" value="male" <?= ($form_data['gender'] ?? '') === 'male' ? 'checked' : '' ?>> Male</label>
                            <label><input type="radio" name="gender" value="female" <?= ($form_data['gender'] ?? '') === 'female' ? 'checked' : '' ?>> Female</label>
                            <label><input type="radio" name="gender" value="other" <?= ($form_data['gender'] ?? '') === 'other' ? 'checked' : '' ?>> Other</label>
                        </div>
                        <div class="error" id="error-gender"><?= $errors['gender'] ?? '' ?></div>
                    </div>

                    <!-- Religion -->
                    <div class="form-group">
                        <label for="religion">Religion <span class="required">*</span></label>
                        <select id="religion" name="religion">
                            <option value="">-- Select --</option>
                            <option value="hindu" <?= ($form_data['religion'] ?? '') === 'hindu' ? 'selected' : '' ?>>Hindu</option>
                            <option value="muslim" <?= ($form_data['religion'] ?? '') === 'muslim' ? 'selected' : '' ?>>Muslim</option>
                            <option value="christian" <?= ($form_data['religion'] ?? '') === 'christian' ? 'selected' : '' ?>>Christian</option>
                            <option value="sikh" <?= ($form_data['religion'] ?? '') === 'sikh' ? 'selected' : '' ?>>Sikh</option>
                            <option value="jain" <?= ($form_data['religion'] ?? '') === 'jain' ? 'selected' : '' ?>>Jain</option>
                            <option value="buddhist" <?= ($form_data['religion'] ?? '') === 'buddhist' ? 'selected' : '' ?>>Buddhist</option>
                            <option value="other" <?= ($form_data['religion'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                        <div class="error" id="error-religion"><?= $errors['religion'] ?? '' ?></div>
                    </div>

                    <!-- Education -->
                    <div class="form-group">
                        <label for="education">Education <span class="required">*</span></label>
                        <select id="education" name="education">
                            <option value="">-- Select --</option>
                            <option value="highschool" <?= ($form_data['education'] ?? '') === 'highschool' ? 'selected' : '' ?>>High School</option>
                            <option value="bachelor" <?= ($form_data['education'] ?? '') === 'bachelor' ? 'selected' : '' ?>>Bachelor’s Degree</option>
                            <option value="master" <?= ($form_data['education'] ?? '') === 'master' ? 'selected' : '' ?>>Master’s Degree</option>
                            <option value="phd" <?= ($form_data['education'] ?? '') === 'phd' ? 'selected' : '' ?>>PhD / Doctorate</option>
                            <option value="diploma" <?= ($form_data['education'] ?? '') === 'diploma' ? 'selected' : '' ?>>Diploma</option>
                            <option value="other" <?= ($form_data['education'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                        <div class="error" id="error-education"><?= $errors['education'] ?? '' ?></div>
                    </div>

                    <!-- Profession -->
                    <div class="form-group">
                        <label for="profession">Profession <span class="required">*</span></label>
                        <input type="text" id="profession" name="profession" placeholder="e.g. Software Engineer" value="<?= htmlspecialchars($form_data['profession'] ?? '') ?>">
                        <div class="error" id="error-profession"><?= $errors['profession'] ?? '' ?></div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="example@domain.com" value="<?= htmlspecialchars($form_data['email'] ?? '') ?>">
                        <div class="error" id="error-email"><?= $errors['email'] ?? '' ?></div>
                    </div>

                    <!-- Phone -->
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>">
                        <div class="error" id="error-phone"><?= $errors['phone'] ?? '' ?></div>
                    </div>

                    <!-- Address -->
                    <div class="form-group full-width">
                        <label for="address">Address (optional)</label>
                        <textarea id="address" name="address" rows="3" placeholder="Your current address"><?= htmlspecialchars($form_data['address'] ?? '') ?></textarea>
                    </div>

                    <!-- Photo Upload -->
                    <div class="form-group full-width">
                        <label for="photo">Upload Photo (optional)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="photo" name="photo" accept="image/*">
                            <div class="custom-file-label">Choose an image (JPG, PNG, GIF, WEBP, max 2MB)</div>
                        </div>
                        <div class="error" id="error-photo"><?= $errors['photo'] ?? '' ?></div>
                        <div class="photo-preview" id="photoPreviewContainer" style="<?= (!empty($form_data['photo']) && file_exists(UPLOAD_DIR . $form_data['photo'])) ? '' : 'display: none;' ?>">
                            <img id="photoPreview" src="<?= (!empty($form_data['photo']) && file_exists(UPLOAD_DIR . $form_data['photo'])) ? 'uploads/' . htmlspecialchars($form_data['photo']) : '#' ?>" alt="Your photo preview">
                        </div>
                        <?php if (!empty($form_data['photo']) && file_exists(UPLOAD_DIR . $form_data['photo'])): ?>
                            <div class="remove-photo" style="margin-top: 0.8rem;">
                                <label><input type="checkbox" name="remove_photo" value="1"> Remove current photo</label>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Update Biodata</button>
                    <button type="reset" class="btn-reset">Reset</button>
                    <a href="index.php" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>© 2025 Matrimonial CRUD | Built with care</p>
    </footer>
</div>

<script>
    window.initialPhotoUrl = <?= (!empty($form_data['photo']) && file_exists(UPLOAD_DIR . $form_data['photo'])) ? json_encode('uploads/' . $form_data['photo']) : 'null' ?>;
</script>
<script src="script.js"></script>
</body>
</html>