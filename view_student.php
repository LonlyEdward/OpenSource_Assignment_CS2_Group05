<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$conn = getConnection();
$id   = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT s.*, sc.name AS school_name, sc.type AS school_type, sc.region, sc.district FROM students s JOIN schools sc ON s.school_id=sc.id WHERE s.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    flashMessage('error', 'Student not found.');
    header("Location: students.php");
    exit();
}

$student   = $result->fetch_assoc();
$pageTitle = $student['first_name'] . ' ' . $student['last_name'];

require_once 'includes/header.php';
?>

<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px">
    <div>
        <h1><i class="fas fa-id-card"></i> Student Profile</h1>
        <p>Viewing details for <strong><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></strong></p>
    </div>
    <div class="btn-group">
        <a href="edit_student.php?id=<?= $student['id'] ?>" class="btn btn-success"><i class="fas fa-edit"></i> Edit</a>
        <a href="students.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;flex-wrap:wrap">

    <!-- Left: Identity card -->
    <div class="card" style="text-align:center">
        <div style="width:100px;height:100px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:2.5rem;color:#fff">
            <?= strtoupper(substr($student['first_name'],0,1) . substr($student['last_name'],0,1)) ?>
        </div>
        <h2 style="font-size:1.2rem;color:var(--primary)"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h2>
        <p style="color:var(--text-muted);margin:4px 0"><code><?= htmlspecialchars($student['reg_number']) ?></code></p>
        <span class="badge badge-<?= $student['status'] ?>" style="margin-top:8px;display:inline-block"><?= ucfirst($student['status']) ?></span>

        <hr style="margin:16px 0;border:none;border-top:1px solid var(--border)">

        <div style="text-align:left;font-size:.85rem">
            <div style="margin-bottom:10px">
                <div style="color:var(--text-muted);font-size:.78rem;font-weight:600;text-transform:uppercase">School</div>
                <div><?= htmlspecialchars($student['school_name']) ?></div>
            </div>
            <div style="margin-bottom:10px">
                <div style="color:var(--text-muted);font-size:.78rem;font-weight:600;text-transform:uppercase">Level</div>
                <div><?= ucfirst($student['school_type']) ?> School</div>
            </div>
            <div style="margin-bottom:10px">
                <div style="color:var(--text-muted);font-size:.78rem;font-weight:600;text-transform:uppercase">Class</div>
                <div><?= htmlspecialchars($student['class_name']) ?></div>
            </div>
            <div>
                <div style="color:var(--text-muted);font-size:.78rem;font-weight:600;text-transform:uppercase">Enrolled</div>
                <div><?= date('d F Y', strtotime($student['enrolled_at'])) ?></div>
            </div>
        </div>
    </div>

    <!-- Right: Details -->
    <div>
        <div class="card">
            <div class="card-title"><i class="fas fa-user"></i> Personal Information</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <label>First Name</label>
                    <p><?= htmlspecialchars($student['first_name']) ?></p>
                </div>
                <div class="detail-item">
                    <label>Last Name</label>
                    <p><?= htmlspecialchars($student['last_name']) ?></p>
                </div>
                <div class="detail-item">
                    <label>Date of Birth</label>
                    <p><?= date('d F Y', strtotime($student['date_of_birth'])) ?></p>
                </div>
                <div class="detail-item">
                    <label>Gender</label>
                    <p><?= htmlspecialchars($student['gender']) ?></p>
                </div>
                <div class="detail-item" style="grid-column:1/-1">
                    <label>Address</label>
                    <p><?= htmlspecialchars($student['address'] ?: 'N/A') ?></p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-school"></i> School Information</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <label>School Name</label>
                    <p><?= htmlspecialchars($student['school_name']) ?></p>
                </div>
                <div class="detail-item">
                    <label>School Level</label>
                    <p><?= ucfirst($student['school_type']) ?> School</p>
                </div>
                <div class="detail-item">
                    <label>Region</label>
                    <p><?= htmlspecialchars($student['region']) ?></p>
                </div>
                <div class="detail-item">
                    <label>District</label>
                    <p><?= htmlspecialchars($student['district']) ?></p>
                </div>
                <div class="detail-item">
                    <label>Class</label>
                    <p><?= htmlspecialchars($student['class_name']) ?></p>
                </div>
                <div class="detail-item">
                    <label>Registration Number</label>
                    <p><code><?= htmlspecialchars($student['reg_number']) ?></code></p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-phone"></i> Parent / Guardian</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Parent / Guardian Name</label>
                    <p><?= htmlspecialchars($student['parent_name']) ?></p>
                </div>
                <div class="detail-item">
                    <label>Phone Number</label>
                    <p><?= htmlspecialchars($student['parent_phone']) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; $conn->close(); ?>
