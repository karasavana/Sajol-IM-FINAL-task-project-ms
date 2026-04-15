<?php
/**
 * Milestones List Page
 * 
 * Display all milestones with project and status
 */
require_once __DIR__ . '/../config/db.php';

// Fetch all milestones with project information
$stmt = $pdo->prepare("
    SELECT m.milestone_id, m.milestone_name, m.due_date, m.status, p.project_name
    FROM milestones m
    LEFT JOIN projects p ON m.project_id = p.project_id
    ORDER BY m.milestone_id DESC
");
$stmt->execute();
$milestones = $stmt->fetchAll();

$pageTitle = 'Milestones';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Milestones</h2>
        <a href="/task-project management system/milestones/create.php" class="btn btn-primary">+ Add Milestone</a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Milestone Name</th>
                    <th>Project</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($milestones)): ?>
                    <?php foreach ($milestones as $milestone): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($milestone['milestone_name']); ?></td>
                            <td><?php echo htmlspecialchars($milestone['project_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars(date('M d, Y', strtotime($milestone['due_date']))); ?></td>
                            <td>
                                <span class="badge <?php echo htmlspecialchars($milestone['status']); ?>">
                                    <?php echo htmlspecialchars(str_replace('_', ' ', $milestone['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/task-project management system/milestones/edit.php?id=<?php echo htmlspecialchars($milestone['milestone_id']); ?>" class="btn btn-edit">Edit</a>
                                    <a href="/task-project management system/milestones/delete.php?id=<?php echo htmlspecialchars($milestone['milestone_id']); ?>" class="btn btn-delete">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #94a3b8; padding: 2rem;">No milestones found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
