<?php
/**
 * Tasks List Page
 * 
 * Display all tasks with milestone and assigned user
 */
require_once __DIR__ . '/../config/db.php';

// Fetch all tasks with milestone and assigned user information
$stmt = $pdo->prepare("
    SELECT t.task_id, t.task_name, t.status, m.milestone_name, u.username as assigned_user
    FROM tasks t
    LEFT JOIN milestones m ON t.milestone_id = m.milestone_id
    LEFT JOIN users u ON t.assigned_to = u.user_id
    ORDER BY t.task_id DESC
");
$stmt->execute();
$tasks = $stmt->fetchAll();

$pageTitle = 'Tasks';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Tasks</h2>
        <a href="/task-project management system/tasks/create.php" class="btn btn-primary">+ Add Task</a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Task Name</th>
                    <th>Milestone</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tasks)): ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($task['task_name']); ?></td>
                            <td><?php echo htmlspecialchars($task['milestone_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($task['assigned_user'] ?? 'Unassigned'); ?></td>
                            <td>
                                <span class="badge <?php echo htmlspecialchars($task['status']); ?>">
                                    <?php echo htmlspecialchars(str_replace('_', ' ', $task['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/task-project management system/tasks/edit.php?id=<?php echo htmlspecialchars($task['task_id']); ?>" class="btn btn-edit">Edit</a>
                                    <a href="/task-project management system/tasks/delete.php?id=<?php echo htmlspecialchars($task['task_id']); ?>" class="btn btn-delete">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #94a3b8; padding: 2rem;">No tasks found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
