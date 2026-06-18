<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$conn      = getConnection();
$pageTitle = "Search Students";

$query      = sanitize($conn, $_GET['q']      ?? '');
$searchType = sanitize($conn, $_GET['type']   ?? 'any');
$results    = null;
$count      = 0;

if ($query !== '') {
    switch ($searchType) {
        case 'reg':
            $where = "s.reg_number LIKE '%$query%'";
            break;
        case 'name':
            $where = "(s.first_name LIKE '%$query%' OR s.last_name LIKE '%$query%' OR CONCAT(s.first_name,' ',s.last_name) LIKE '%$query%')";
            break;
        case 'parent':
            $where = "s.parent_name LIKE '%$query%'";
            break;
        default:
            $where = "(s.reg_number LIKE '%$query%' OR s.first_name LIKE '%$query%' OR s.last_name LIKE '%$query%' OR CONCAT(s.first_name,' ',s.last_name) LIKE '%$query%' OR s.parent_name LIKE '%$query%')";
    }
    $sql     = "SELECT s.*, sc.name AS school_name, sc.type AS school_type FROM students s JOIN schools sc ON s.school_id=sc.id WHERE $where ORDER BY s.first_name";
    $results = $conn->query($sql);
    $count   = $results ? $results->num_rows : 0;
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-search"></i> Search Students</h1>
    <p>Search by registration number, name, or parent name.</p>
</div>

<div class="card">
    <form method="GET">
        <div class="form-grid" style="grid-template-columns:2fr 1fr auto">
            <div class="form-group">
                <label>Search Query</label>
                <input type="text" name="q" placeholder="Enter registration number, student name, or parent name..."
                       value="<?= htmlspecialchars($query) ?>" autofocus>
            </div>
            <div class="form-group">
                <label>Search By</label>
                <select name="type">
                    <option value="any"    <?= $searchType === 'any'    ? 'selected' : '' ?>>Any Field</option>
                    <option value="reg"    <?= $searchType === 'reg'    ? 'selected' : '' ?>>Registration Number</option>
                    <option value="name"   <?= $searchType === 'name'   ? 'selected' : '' ?>>Student Name</option>
                    <option value="parent" <?= $searchType === 'parent' ? 'selected' : '' ?>>Parent Name</option>
                </select>
            </div>
            <div class="form-group" style="justify-content:flex-end">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </div>
        </div>
    </form>
</div>

<?php if ($query !== ''): ?>
<div class="card">
    <div class="card-title">
        <i class="fas fa-list"></i>
        Search Results
        <span style="margin-left:auto;font-size:.85rem;font-weight:400;color:var(--text-muted)"><?= $count ?> result<?= $count != 1 ? 's' : '' ?> for "<strong><?= htmlspecialchars($query) ?></strong>"</span>
    </div>

    <?php if ($count === 0): ?>
        <div style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="fas fa-search" style="font-size:3rem;display:block;margin-bottom:12px;opacity:.4"></i>
            <p>No students matched your search.</p>
            <p style="font-size:.85rem;margin-top:6px">Try searching by a different term or check the spelling.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Reg. Number</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>School</th>
                        <th>Level</th>
                        <th>Class</th>
                        <th>Parent</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($row['reg_number']) ?></code></td>
                        <td><strong><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['gender']) ?></td>
                        <td><?= htmlspecialchars($row['school_name']) ?></td>
                        <td><?= ucfirst($row['school_type']) ?></td>
                        <td><?= htmlspecialchars($row['class_name']) ?></td>
                        <td><?= htmlspecialchars($row['parent_name']) ?></td>
                        <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                        <td>
                            <div class="btn-group">
                                <a href="view_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a>
                                <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-edit"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php else: ?>
<div style="text-align:center;padding:50px;color:var(--text-muted)">
    <i class="fas fa-search" style="font-size:4rem;display:block;margin-bottom:16px;color:var(--primary);opacity:.3"></i>
    <p style="font-size:1.1rem">Enter a search term above to find students</p>
    <p style="font-size:.85rem;margin-top:8px">You can search by registration number, full name, or parent/guardian name.</p>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; $conn->close(); ?>
