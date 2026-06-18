<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$conn = getConnection();
$id   = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    flashMessage('error', 'Student not found.');
    header("Location: students.php");
    exit();
}

$student   = $result->fetch_assoc();
$pageTitle = "Edit " . $student['first_name'];
$schools   = $conn->query("SELECT id, name, type FROM schools ORDER BY name");
$error     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name   = sanitize($conn, $_POST['first_name']    ?? '');
    $last_name    = sanitize($conn, $_POST['last_name']     ?? '');
    $dob          = sanitize($conn, $_POST['date_of_birth'] ?? '');
    $gender       = sanitize($conn, $_POST['gender']        ?? '');
    $school_id    = (int)($_POST['school_id']               ?? 0);
    $class_name   = sanitize($conn, $_POST['class_name']    ?? '');
    $parent_name  = sanitize($conn, $_POST['parent_name']   ?? '');
    $parent_phone = sanitize($conn, $_POST['parent_phone']  ?? '');
    $address      = sanitize($conn, $_POST['address']       ?? '');
    $enrolled_at  = sanitize($conn, $_POST['enrolled_at']   ?? '');
    $status       = sanitize($conn, $_POST['status']        ?? 'active');

    if ($first_name && $last_name && $dob && $gender && $school_id && $class_name && $parent_name && $parent_phone && $enrolled_at) {
        $upd = $conn->prepare("UPDATE students SET first_name=?,last_name=?,date_of_birth=?,gender=?,school_id=?,class_name=?,parent_name=?,parent_phone=?,address=?,enrolled_at=?,status=? WHERE id=?");
        $upd->bind_param("ssssississsi", $first_name,$last_name,$dob,$gender,$school_id,$class_name,$parent_name,$parent_phone,$address,$enrolled_at,$status,$id);
        if ($upd->execute()) {
            flashMessage('success', 'Student record updated successfully.');
            header("Location: view_student.php?id=$id");
            exit();
        } else {
            $error = "Update failed: " . $conn->error;
        }
    } else {
        $error = "Please fill in all required fields.";
        // Merge POST into student for re-display
        $student = array_merge($student, $_POST);
    }
}

require_once 'includes/header.php';
?>
<div class="page-header">
    <h1><i class="fas fa-edit"></i> Edit Student</h1>
    <p>Updating record for <strong><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></strong> &mdash; <code><?= htmlspecialchars($student['reg_number']) ?></code></p>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?><button class="alert-close" onclick="this.parentElement.remove()">&times;</button></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>First Name <span style="color:red">*</span></label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name <span style="color:red">*</span></label>
                <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Date of Birth <span style="color:red">*</span></label>
                <input type="date" name="date_of_birth" value="<?= htmlspecialchars($student['date_of_birth']) ?>" required>
            </div>
            <div class="form-group">
                <label>Gender <span style="color:red">*</span></label>
                <select name="gender" required>
                    <option value="Male"   <?= $student['gender'] === 'Male'   ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $student['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>School <span style="color:red">*</span></label>
                <select name="school_id" required>
                    <?php $schools->data_seek(0); while ($s = $schools->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>" <?= $student['school_id'] == $s['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?> (<?= ucfirst($s['type']) ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Class <span style="color:red">*</span></label>
                <input type="text" name="class_name" value="<?= htmlspecialchars($student['class_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Parent / Guardian Name <span style="color:red">*</span></label>
                <input type="text" name="parent_name" value="<?= htmlspecialchars($student['parent_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Parent Phone <span style="color:red">*</span></label>
                <input type="text" name="parent_phone" value="<?= htmlspecialchars($student['parent_phone']) ?>" required>
            </div>
            <div class="form-group">
                <label>Enrollment Date <span style="color:red">*</span></label>
                <input type="date" name="enrolled_at" value="<?= htmlspecialchars($student['enrolled_at']) ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php foreach (['active','inactive','graduated','transferred'] as $st): ?>
                    <option value="<?= $st ?>" <?= $student['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group full">
                <label>Address</label>
                <textarea name="address"><?= htmlspecialchars($student['address']) ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Changes</button>
            <a href="view_student.php?id=<?= $id ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; $conn->close(); ?>
