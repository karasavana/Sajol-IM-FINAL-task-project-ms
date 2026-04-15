<?php
/**
 * Projects List Page
 * 
 * Display all projects with owner and status
 */
require_once __DIR__ . '/../config/db.php';

// Fetch all projects with owner information
$stmt = $pdo->prepare("
    SELECT p.project_id, p.project_name, p.description, p.status, u.username as owner_name
    FROM projects p
    LEFT JOIN users u ON p.owner_id = u.user_id
    ORDER BY p.project_id DESC
");
$stmt->execute();
$projects = $stmt->fetchAll();

$pageTitle = 'Projects';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Projects</h2>
        <a href="/task-project management system/projects/create.php" class="btn btn-primary">+ Add Project</a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Description</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($projects)): ?>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($project['project_name']); ?></td>
                            <td><?php echo htmlspecialchars(substr($project['description'] ?? '', 0, 50) . (strlen($project['description'] ?? '') > 50 ? '...' : '')); ?></td>
                            <td><?php echo htmlspecialchars($project['owner_name'] ?? 'Unassigned'); ?></td>
                            <td>
                                <span class="badge <?php echo htmlspecialchars($project['status']); ?>">
                                    <?php echo htmlspecialchars(str_replace('_', ' ', $project['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/task-project management system/projects/edit.php?id=<?php echo htmlspecialchars($project['project_id']); ?>" class="btn btn-edit">Edit</a>
                                    <a href="/task-project management system/projects/delete.php?id=<?php echo htmlspecialchars($project['project_id']); ?>" class="btn btn-delete">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #94a3b8; padding: 2rem;">No projects found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
