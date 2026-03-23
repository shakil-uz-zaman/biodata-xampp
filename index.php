<?php
require_once 'config.php';
$result = $conn->query("SELECT * FROM matrimonial_biodata ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata List - Matrimonial CRUD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>🌸 Matrimonial Biodata Directory</h1>
        <p>Manage all profiles</p>
    </header>

    <div class="card">
        <div class="card-header">
            <h2>All Biodata</h2>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['msg'])): ?>
                <div class="message">
                    <?php if ($_GET['msg'] === 'created'): ?>
                        ✅ Biodata created successfully!
                    <?php elseif ($_GET['msg'] === 'updated'): ?>
                        ✅ Biodata updated successfully!
                    <?php elseif ($_GET['msg'] === 'deleted'): ?>
                        ✅ Biodata deleted successfully!
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <a href="create.php" class="add-btn">+ Add New Biodata</a>

            <div class="table-wrapper">
                <table class="biodata-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Full Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Religion</th>
                            <th>Profession</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): 
                                $age = (new DateTime($row['dob']))->diff(new DateTime())->y;
                            ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td>
                                        <?php if ($row['photo'] && file_exists(UPLOAD_DIR . $row['photo'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($row['photo']) ?>" class="photo-thumb" alt="Photo">
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                                    <td><?= $age ?></td>
                                    <td><?= ucfirst($row['gender']) ?></td>
                                    <td><?= ucfirst($row['religion']) ?></td>
                                    <td><?= htmlspecialchars($row['profession']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td class="action-buttons">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                                        <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this biodata?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" style="text-align: center;">No biodata found. <a href="create.php">Create one now</a>.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2025 Matrimonial CRUD | Built with care</p>
    </footer>
</div>
</body>
</html>