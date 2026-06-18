<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$conn      = getConnection();
$pageTitle = "All Students";

$perPage = 15;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

$filterSchool = (int)($_GET['school']  ?? 0);
$filterStatus = sanitize($conn, $_GET['status'] ?? '');
$filterType   = sanitize($conn, $_GET['type']   ?? '');

$where = ["1=1"];
if ($filterSchool) $where[] = "s.school_id = $filterSchool";
if ($filterStatus) $where[] = "s.status = '$filterStatus'";
if ($filterType)   $where[] = "sc.type = '$filterType'";
$whereSQL = implode(' AND ', $where);

$total = $conn->query("SELECT COUNT(*) AS c FROM students s JOIN schools sc ON s.school_id=sc.id WHERE $whereSQL")->fetch_assoc()['c'];
$pages = ceil($total / $perPage);

$result = $conn->query("SELECT s.*, sc.name AS school_name, sc.type AS school_type FROM students s JOIN schools sc ON s.school_id=sc.id WHERE $whereSQL ORDER BY s.created_at DESC LIMIT $perPage OFFSET $offset");

$schools = $conn->query("SELECT id, name FROM schools ORDER BY name");

require_once 'includes/header.php';
?>
<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px">
    <div>
        <h1><i class="fas fa-users"></i> All Students</h1>
        <p>Showing <?= $total ?> student<?= $total != 1 ? 's' : '' ?> registered in the system.</p>
    </div>
    <a href="register_student.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register New</a>
</div>

<!-- Filters -->
<div class="card" style="padding:16px">
    <form method="GET" class="search-box">
        <div class="form-group" style="flex:1;min-width:160px">
            <label>School</label>
            <select name="school">
                <option value="">All Schools</option>
                <?php while ($s = $schools->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>" <?= $filterSchool == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group" style="min-width:130px">
            <label>Level</label>
            <select name="type">
                <option value="">All</option>
                <option value="primary"   <?= $filterType === 'primary'   ? 'selected' : '' ?>>Primary</option>
                <option value="secondary" <?= $filterType === 'secondary' ? 'selected' : '' ?>>Secondary</option>
            </select>
        </div>
        <div class="form-group" style="min-width:130px">
            <label>Status</label>
            <select name="status">
                <option value="">All</option>
                <option value="active"      <?= $filterStatus === 'active'      ? 'selected' : '' ?>>Active</option>
                <option value="inactive"    <?= $filterStatus === 'inactive'    ? 'selected' : '' ?>>Inactive</option>
                <option value="graduated"   <?= $filterStatus === 'graduated'   ? 'selected' : '' ?>>Graduated</option>
                <option value="transferred" <?= $filterStatus === 'transferred' ? 'selected' : '' ?>>Transferred</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;align-items:flex-end">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <a href="students.php" class="btn btn-secondary"><i class="fas fa-redo"></i> Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Reg. Number</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>School</th>
                    <th>Level</th>
                    <th>Class</th>
                    <th>Status</th>
                    <th>Enrolled</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result->num_rows === 0): ?>
                <tr><td colspan="10" style="text-align:center;padding:30px;color:var(--text-muted)"><i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>No students found.</td></tr>
            <?php else: $i = $offset + 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><code><?= htmlspecialchars($row['reg_number']) ?></code></td>
                    <td><strong><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></strong></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><?= htmlspecialchars($row['school_name']) ?></td>
                    <td><?= ucfirst($row['school_type']) ?></td>
                    <td><?= htmlspecialchars($row['class_name']) ?></td>
                    <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                    <td><?= date('d M Y', strtotime($row['enrolled_at'])) ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="view_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary" title="View"><i class="fas fa-eye"></i></a>
                            <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success" title="Edit"><i class="fas fa-edit"></i></a>
                            <?php if (isAdmin()): ?>
                            <a href="delete_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this student?')"><i class="fas fa-trash"></i></a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>&school=<?= $filterSchool ?>&status=<?= $filterStatus ?>&type=<?= $filterType ?>">&laquo; Prev</a><?php endif; ?>
        <?php for ($p = max(1,$page-2); $p <= min($pages,$page+2); $p++): ?>
            <?php if ($p == $page): ?>
                <span class="active"><?= $p ?></span>
            <?php else: ?>
                <a href="?page=<?= $p ?>&school=<?= $filterSchool ?>&status=<?= $filterStatus ?>&type=<?= $filterType ?>"><?= $p ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $pages): ?><a href="?page=<?= $page+1 ?>&school=<?= $filterSchool ?>&status=<?= $filterStatus ?>&type=<?= $filterType ?>">Next &raquo;</a><?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; $conn->close(); ?>
