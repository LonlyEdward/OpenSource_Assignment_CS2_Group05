<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$conn = getConnection();
$pageTitle = "Dashboard";

// Stats
$totalStudents = $conn->query("SELECT COUNT(*) AS c FROM students")->fetch_assoc()['c'];
$activeStudents = $conn->query("SELECT COUNT(*) AS c FROM students WHERE status='active'")->fetch_assoc()['c'];
$primaryStudents = $conn->query("SELECT COUNT(*) AS c FROM students s JOIN schools sc ON s.school_id=sc.id WHERE sc.type='primary'")->fetch_assoc()['c'];
$secondaryStudents = $conn->query("SELECT COUNT(*) AS c FROM students s JOIN schools sc ON s.school_id=sc.id WHERE sc.type='secondary'")->fetch_assoc()['c'];
$totalSchools = $conn->query("SELECT COUNT(*) AS c FROM schools")->fetch_assoc()['c'];
$totalUsers = $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];

// Recent students
$recent = $conn->query("SELECT s.*, sc.name AS school_name FROM students s JOIN schools sc ON s.school_id=sc.id ORDER BY s.created_at DESC LIMIT 8");

$conn->close();
require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-th-large"></i> Dashboard</h1>
    <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong> &mdash; <?= date('l, d F Y') ?></p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-icon" style="color:var(--success)"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="num"><?= $totalStudents ?></div>
            <div class="lbl">Total Students</div>
        </div>
    </div>
    <div class="stat-card gold">
        <div class="stat-icon" style="color:var(--accent)"><i class="fas fa-user-check"></i></div>
        <div class="stat-info">
            <div class="num"><?= $activeStudents ?></div>
            <div class="lbl">Active Students</div>
        </div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon" style="color:var(--info)"><i class="fas fa-school"></i></div>
        <div class="stat-info">
            <div class="num"><?= $primaryStudents ?></div>
            <div class="lbl">Primary School</div>
        </div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon" style="color:var(--danger)"><i class="fas fa-university"></i></div>
        <div class="stat-info">
            <div class="num"><?= $secondaryStudents ?></div>
            <div class="lbl">Secondary School</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:var(--primary)"><i class="fas fa-building"></i></div>
        <div class="stat-info">
            <div class="num"><?= $totalSchools ?></div>
            <div class="lbl">Schools</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:var(--primary)"><i class="fas fa-user-shield"></i></div>
        <div class="stat-info">
            <div class="num"><?= $totalUsers ?></div>
            <div class="lbl">System Users</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-title"><i class="fas fa-bolt"></i> Quick Actions</div>
    <div class="btn-group">
        <a href="register_student.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register Student</a>
        <a href="students.php" class="btn btn-success"><i class="fas fa-list"></i> View All Students</a>
        <a href="search.php" class="btn btn-secondary"><i class="fas fa-search"></i> Search Student</a>
        <?php if (isAdmin()): ?>
        <a href="users.php" class="btn btn-secondary"><i class="fas fa-users-cog"></i> Manage Users</a>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Registrations -->
<div class="card">
    <div class="card-title"><i class="fas fa-clock"></i> Recent Registrations</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Reg. Number</th>
                    <th>Name</th>
                    <th>School</th>
                    <th>Class</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $recent->fetch_assoc()): ?>
                <tr>
                    <td><code><?= htmlspecialchars($row['reg_number']) ?></code></td>
                    <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                    <td><?= htmlspecialchars($row['school_name']) ?></td>
                    <td><?= htmlspecialchars($row['class_name']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                    <td>
                        <a href="view_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px">
        <a href="students.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
