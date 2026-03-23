<?php
require_once 'config.php';

$errors = [];
$form_data = [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (keep the same PHP logic as before)
    // No changes needed to backend logic, only frontend HTML is updated.
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Biodata - Matrimonial CRUD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>🌸 Matrimonial Biodata</h1>
        <p>Please fill in your details honestly. All information is kept confidential.</p>
    </header>

    <div class="card">
        <div class="card-header">
            <h2>Create New Profile</h2>
        </div>
        <div class="card-body">
            <form id="biodataForm" method="POST" action="create.php" enctype="multipart/form-data" novalidate>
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

                    <!-- Gender (full-width for better layout) -->
                    <div class="form-group full-width">
                        <label>Gender <span class="required">*</span></label>
                        <div class="radio-group">
                            <label><input type="radio" name="gender" value="male" <?= (isset($form_data['gender']) && $form_data['gender'] === 'male') ? 'checked' : '' ?>> Male</label>
                            <label><input type="radio" name="gender" value="female" <?= (isset($form_data['gender']) && $form_data['gender'] === 'female') ? 'checked' : '' ?>> Female</label>
                            <label><input type="radio" name="gender" value="other" <?= (isset($form_data['gender']) && $form_data['gender'] === 'other') ? 'checked' : '' ?>> Other</label>
                        </div>
                        <div class="error" id="error-gender"><?= $errors['gender'] ?? '' ?></div>
                    </div>

                    <!-- Religion -->
                    <div class="form-group">
                        <label for="religion">Religion <span class="required">*</span></label>
                        <select id="religion" name="religion">
                            <option value="">-- Select --</option>
                            <option value="hindu" <?= (isset($form_data['religion']) && $form_data['religion'] === 'hindu') ? 'selected' : '' ?>>Hindu</option>
                            <option value="muslim" <?= (isset($form_data['religion']) && $form_data['religion'] === 'muslim') ? 'selected' : '' ?>>Muslim</option>
                            <option value="christian" <?= (isset($form_data['religion']) && $form_data['religion'] === 'christian') ? 'selected' : '' ?>>Christian</option>
                            <option value="sikh" <?= (isset($form_data['religion']) && $form_data['religion'] === 'sikh') ? 'selected' : '' ?>>Sikh</option>
                            <option value="jain" <?= (isset($form_data['religion']) && $form_data['religion'] === 'jain') ? 'selected' : '' ?>>Jain</option>
                            <option value="buddhist" <?= (isset($form_data['religion']) && $form_data['religion'] === 'buddhist') ? 'selected' : '' ?>>Buddhist</option>
                            <option value="other" <?= (isset($form_data['religion']) && $form_data['religion'] === 'other') ? 'selected' : '' ?>>Other</option>
                        </select>
                        <div class="error" id="error-religion"><?= $errors['religion'] ?? '' ?></div>
                    </div>

                    <!-- Education -->
                    <div class="form-group">
                        <label for="education">Education <span class="required">*</span></label>
                        <select id="education" name="education">
                            <option value="">-- Select --</option>
                            <option value="highschool" <?= (isset($form_data['education']) && $form_data['education'] === 'highschool') ? 'selected' : '' ?>>High School</option>
                            <option value="bachelor" <?= (isset($form_data['education']) && $form_data['education'] === 'bachelor') ? 'selected' : '' ?>>Bachelor’s Degree</option>
                            <option value="master" <?= (isset($form_data['education']) && $form_data['education'] === 'master') ? 'selected' : '' ?>>Master’s Degree</option>
                            <option value="phd" <?= (isset($form_data['education']) && $form_data['education'] === 'phd') ? 'selected' : '' ?>>PhD / Doctorate</option>
                            <option value="diploma" <?= (isset($form_data['education']) && $form_data['education'] === 'diploma') ? 'selected' : '' ?>>Diploma</option>
                            <option value="other" <?= (isset($form_data['education']) && $form_data['education'] === 'other') ? 'selected' : '' ?>>Other</option>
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

                    <!-- Address (full-width) -->
                    <div class="form-group full-width">
                        <label for="address">Address (optional)</label>
                        <textarea id="address" name="address" rows="3" placeholder="Your current address"><?= htmlspecialchars($form_data['address'] ?? '') ?></textarea>
                    </div>

                    <!-- Photo Upload (full-width) -->
                    <div class="form-group full-width">
                        <label for="photo">Upload Photo (optional)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="photo" name="photo" accept="image/*">
                            <div class="custom-file-label">Choose an image (JPG, PNG, GIF, WEBP, max 2MB)</div>
                        </div>
                        <div class="error" id="error-photo"><?= $errors['photo'] ?? '' ?></div>
                        <div class="photo-preview" id="photoPreviewContainer" style="display: none;">
                            <img id="photoPreview" src="#" alt="Your photo preview">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Submit Biodata</button>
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

<script src="script.js"></script>
</body>
</html>