<?php
/**
 * Users List Page
 * 
 * Display all users in a table with edit/delete actions
 */
require_once __DIR__ . '/../config/db.php';

// Fetch all users
$stmt = $pdo->prepare("SELECT user_id, username, email, role FROM users ORDER BY user_id DESC");
$stmt->execute();
$users = $stmt->fetchAll();

$pageTitle = 'Users';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Users</h2>
        <a href="/task-project management system/users/create.php" class="btn btn-primary">+ Add User</a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge" style="background-color: #e0e7ff; color: #3730a3;">
                                    <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/task-project management system/users/edit.php?id=<?php echo htmlspecialchars($user['user_id']); ?>" class="btn btn-edit">Edit</a>
                                    <a href="/task-project management system/users/delete.php?id=<?php echo htmlspecialchars($user['user_id']); ?>" class="btn btn-delete">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #94a3b8; padding: 2rem;">No users found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
