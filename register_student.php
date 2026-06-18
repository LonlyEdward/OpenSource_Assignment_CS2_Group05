<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$conn = getConnection();
$pageTitle = "Register Student";

$schools = $conn->query("SELECT id, name, type FROM schools ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_number   = generateRegNumber($conn);
    $first_name   = sanitize($conn, $_POST['first_name']   ?? '');
    $last_name    = sanitize($conn, $_POST['last_name']    ?? '');
    $dob          = sanitize($conn, $_POST['date_of_birth']?? '');
    $gender       = sanitize($conn, $_POST['gender']       ?? '');
    $school_id    = (int)($_POST['school_id']              ?? 0);
    $class_name   = sanitize($conn, $_POST['class_name']   ?? '');
    $parent_name  = sanitize($conn, $_POST['parent_name']  ?? '');
    $parent_phone = sanitize($conn, $_POST['parent_phone'] ?? '');
    $address      = sanitize($conn, $_POST['address']      ?? '');
    $enrolled_at  = sanitize($conn, $_POST['enrolled_at']  ?? '');
    $status       = sanitize($conn, $_POST['status']       ?? 'active');

    if ($first_name && $last_name && $dob && $gender && $school_id && $class_name && $parent_name && $parent_phone && $enrolled_at) {
        $stmt = $conn->prepare("INSERT INTO students (reg_number,first_name,last_name,date_of_birth,gender,school_id,class_name,parent_name,parent_phone,address,enrolled_at,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssisssss", $reg_number,$first_name,$last_name,$dob,$gender,$school_id,$class_name,$parent_name,$parent_phone,$address,$enrolled_at,$status);
        if ($stmt->execute()) {
            flashMessage('success', "Student registered successfully! Reg. Number: $reg_number");
            header("Location: students.php");
            exit();
        } else {
            $error = "Database error: " . $conn->error;
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

require_once 'includes/header.php';
?>
<div class="page-header">
    <h1><i class="fas fa-user-plus"></i> Register New Student</h1>
    <p>Fill in all required fields to register a student.</p>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?><button class="alert-close" onclick="this.parentElement.remove()">&times;</button></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>First Name <span style="color:red">*</span></label>
                <input type="text" name="first_name" placeholder="e.g. Amina" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name <span style="color:red">*</span></label>
                <input type="text" name="last_name" placeholder="e.g. Hassan" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Date of Birth <span style="color:red">*</span></label>
                <input type="date" name="date_of_birth" value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Gender <span style="color:red">*</span></label>
                <select name="gender" required>
                    <option value="">-- Select --</option>
                    <option value="Male"   <?= (($_POST['gender'] ?? '') === 'Male')   ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= (($_POST['gender'] ?? '') === 'Female') ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>School <span style="color:red">*</span></label>
                <select name="school_id" required>
                    <option value="">-- Select School --</option>
                    <?php $schools->data_seek(0); while ($s = $schools->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>" <?= (($_POST['school_id'] ?? '') == $s['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?> (<?= ucfirst($s['type']) ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Class <span style="color:red">*</span></label>
                <input type="text" name="class_name" placeholder="e.g. Std 5 or Form 2" value="<?= htmlspecialchars($_POST['class_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Parent / Guardian Name <span style="color:red">*</span></label>
                <input type="text" name="parent_name" placeholder="Full name" value="<?= htmlspecialchars($_POST['parent_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Parent Phone <span style="color:red">*</span></label>
                <input type="text" name="parent_phone" placeholder="+255700000000" value="<?= htmlspecialchars($_POST['parent_phone'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Enrollment Date <span style="color:red">*</span></label>
                <input type="date" name="enrolled_at" value="<?= htmlspecialchars($_POST['enrolled_at'] ?? date('Y-m-d')) ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active"      <?= (($_POST['status'] ?? 'active') === 'active')      ? 'selected' : '' ?>>Active</option>
                    <option value="inactive"    <?= (($_POST['status'] ?? '') === 'inactive')           ? 'selected' : '' ?>>Inactive</option>
                    <option value="graduated"   <?= (($_POST['status'] ?? '') === 'graduated')          ? 'selected' : '' ?>>Graduated</option>
                    <option value="transferred" <?= (($_POST['status'] ?? '') === 'transferred')        ? 'selected' : '' ?>>Transferred</option>
                </select>
            </div>
            <div class="form-group full">
                <label>Address</label>
                <textarea name="address" placeholder="Street, District, Region"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Register Student</button>
            <a href="students.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
        </div>
    </form>
</div>
<?php require_once 'includes/footer.php'; $conn->close(); ?>
