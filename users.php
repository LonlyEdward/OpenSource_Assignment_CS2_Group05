<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$conn      = getConnection();
$pageTitle = "User Management";
$error     = '';
$editUser  = null;

// Handle create / update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'] ?? '';
    $uid       = (int)($_POST['uid'] ?? 0);
    $username  = sanitize($conn, $_POST['username']  ?? '');
    $email     = sanitize($conn, $_POST['email']     ?? '');
    $full_name = sanitize($conn, $_POST['full_name'] ?? '');
    $role      = sanitize($conn, $_POST['role']      ?? 'staff');
    $password  = $_POST['password'] ?? '';

    if ($action === 'create') {
        if (!$username || !$email || !$full_name || !$password) {
            $error = "All fields are required when creating a user.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username,email,password,role,full_name) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $username, $email, $hash, $role, $full_name);
            if ($stmt->execute()) {
                flashMessage('success', "User '$username' created successfully.");
                header("Location: users.php"); exit();
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    } elseif ($action === 'update' && $uid) {
        if ($password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username=?,email=?,full_name=?,role=?,password=? WHERE id=?");
            $stmt->bind_param("sssssi", $username,$email,$full_name,$role,$hash,$uid);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=?,email=?,full_name=?,role=? WHERE id=?");
            $stmt->bind_param("ssssi", $username,$email,$full_name,$role,$uid);
        }
        if ($stmt->execute()) {
            flashMessage('success', "User updated successfully.");
            header("Location: users.php"); exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    } elseif ($action === 'delete' && $uid) {
        if ($uid == $_SESSION['user_id']) {
            flashMessage('error', "You cannot delete your own account.");
        } else {
            $conn->query("DELETE FROM users WHERE id=$uid");
            flashMessage('success', "User deleted.");
        }
        header("Location: users.php"); exit();
    }
}

// Load user for editing
if (isset($_GET['edit'])) {
    $eid     = (int)$_GET['edit'];
    $er      = $conn->query("SELECT * FROM users WHERE id=$eid");
    $editUser = $er->fetch_assoc();
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-users-cog"></i> User Management</h1>
    <p>Manage system users and their roles.</p>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?><button class="alert-close" onclick="this.parentElement.remove()">&times;</button></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1.5fr;gap:20px;align-items:start;flex-wrap:wrap">

    <!-- Form -->
    <div class="card">
        <div class="card-title">
            <i class="fas fa-<?= $editUser ? 'edit' : 'user-plus' ?>"></i>
            <?= $editUser ? 'Edit User' : 'Create New User' ?>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
            <?php if ($editUser): ?><input type="hidden" name="uid" value="<?= $editUser['id'] ?>"><?php endif; ?>

            <div class="form-group" style="margin-bottom:12px">
                <label>Full Name <span style="color:red">*</span></label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($editUser['full_name'] ?? '') ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:12px">
                <label>Username <span style="color:red">*</span></label>
                <input type="text" name="username" value="<?= htmlspecialchars($editUser['username'] ?? '') ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:12px">
                <label>Email <span style="color:red">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($editUser['email'] ?? '') ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:12px">
                <label>Password <?= $editUser ? '(leave blank to keep current)' : '<span style="color:red">*</span>' ?></label>
                <input type="password" name="password" placeholder="<?= $editUser ? 'New password (optional)' : 'Min 8 characters' ?>" <?= $editUser ? '' : 'required' ?>>
            </div>
            <div class="form-group" style="margin-bottom:16px">
                <label>Role</label>
                <select name="role">
                    <option value="staff"   <?= (($editUser['role'] ?? '') === 'staff')   ? 'selected' : '' ?>>Staff</option>
                    <option value="teacher" <?= (($editUser['role'] ?? '') === 'teacher') ? 'selected' : '' ?>>Teacher</option>
                    <option value="admin"   <?= (($editUser['role'] ?? '') === 'admin')   ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editUser ? 'Update' : 'Create' ?> User</button>
                <?php if ($editUser): ?><a href="users.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a><?php endif; ?>
            </div>
        </form>
    </div>

    <!-- List -->
    <div class="card">
        <div class="card-title"><i class="fas fa-list"></i> System Users (<?= $users->num_rows ?>)</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Name</th><th>Username</th><th>Role</th><th>Created</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php while ($u = $users->fetch_assoc()): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($u['full_name']) ?></strong><br>
                        <small style="color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td>
                        <span class="badge" style="background:<?= $u['role']==='admin'?'#d4edda':'#e2e3e5' ?>;color:<?= $u['role']==='admin'?'#155724':'#383d41' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td style="font-size:.8rem"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="users.php?edit=<?= $u['id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-edit"></i></a>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" style="display:inline" onsubmit="return confirm('Delete user <?= htmlspecialchars($u['username']) ?>?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="uid"    value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                            <?php else: ?>
                            <span class="btn btn-sm btn-secondary" title="Cannot delete self" style="opacity:.4;cursor:not-allowed"><i class="fas fa-trash"></i></span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; $conn->close(); ?>
