<?php
/**
 * Dashboard Home Page
 * 
 * Summary cards and recent tasks overview
 */
require_once __DIR__ . '/config/db.php';

// Session-like data (for now hardcoded)
$pageTitle = 'Dashboard';

// Get statistics
$statsData = [];

// Total Projects
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM projects");
$stmt->execute();
$statsData['projects'] = $stmt->fetch()['count'];

// Total Tasks
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM tasks");
$stmt->execute();
$statsData['tasks'] = $stmt->fetch()['count'];

// Pending Milestones
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM milestones WHERE status != 'completed'");
$stmt->execute();
$statsData['pending_milestones'] = $stmt->fetch()['count'];

// Total Users
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$statsData['users'] = $stmt->fetch()['count'];

// Get recent tasks (last 5)
$stmt = $pdo->prepare("
    SELECT t.task_id, t.task_name, t.status, m.milestone_name, u.username
    FROM tasks t
    LEFT JOIN milestones m ON t.milestone_id = m.milestone_id
    LEFT JOIN users u ON t.assigned_to = u.user_id
    ORDER BY t.task_id DESC
    LIMIT 5
");
$stmt->execute();
$recentTasks = $stmt->fetchAll();

// Get project progress (tasks completed vs total)
$stmt = $pdo->prepare("
    SELECT p.project_id, p.project_name,
           COUNT(DISTINCT t.task_id) as total_tasks,
           SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) as completed_tasks
    FROM projects p
    LEFT JOIN milestones m ON p.project_id = m.project_id
    LEFT JOIN tasks t ON m.milestone_id = t.milestone_id
    GROUP BY p.project_id, p.project_name
");
$stmt->execute();
$projectProgress = $stmt->fetchAll();
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<div class="dashboard-container">
    <h1 style="margin-bottom: 2rem;">Welcome to ProTrack</h1>
    
    <!-- Summary Stats -->
    <div class="stats-grid">
        <div class="stat-card projects">
            <div class="stat-label">Total Projects</div>
            <div class="stat-value"><?php echo htmlspecialchars($statsData['projects']); ?></div>
        </div>
        <div class="stat-card tasks">
            <div class="stat-label">Total Tasks</div>
            <div class="stat-value"><?php echo htmlspecialchars($statsData['tasks']); ?></div>
        </div>
        <div class="stat-card milestones">
            <div class="stat-label">Pending Milestones</div>
            <div class="stat-value"><?php echo htmlspecialchars($statsData['pending_milestones']); ?></div>
        </div>
        <div class="stat-card users">
            <div class="stat-label">Total Users</div>
            <div class="stat-value"><?php echo htmlspecialchars($statsData['users']); ?></div>
        </div>
    </div>
    
    <!-- Recent Tasks Section -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h2>Recent Tasks</h2>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Task Name</th>
                        <th>Milestone</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentTasks)): ?>
                        <?php foreach ($recentTasks as $task): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($task['task_name']); ?></td>
                                <td><?php echo htmlspecialchars($task['milestone_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($task['username'] ?? 'Unassigned'); ?></td>
                                <td>
                                    <span class="badge <?php echo htmlspecialchars($task['status']); ?>">
                                        <?php echo htmlspecialchars(str_replace('_', ' ', $task['status'])); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #94a3b8;">No tasks yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Project Progress Section -->
    <div class="card">
        <div class="card-header">
            <h2>Project Progress</h2>
        </div>
        <?php if (!empty($projectProgress)): ?>
            <?php foreach ($projectProgress as $project): ?>
                <div style="margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="font-weight: 600; color: #1e293b;">
                            <?php echo htmlspecialchars($project['project_name']); ?>
                        </span>
                        <span style="color: #64748b; font-size: 0.9rem;">
                            <?php 
                                $total = (int)$project['total_tasks'] ?: 1;
                                $completed = (int)$project['completed_tasks'] ?: 0;
                                $percentage = (int)(($completed / $total) * 100);
                                echo htmlspecialchars($completed . '/' . $total . ' (' . $percentage . '%)');
                            ?>
                        </span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo htmlspecialchars($percentage); ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center;">No projects yet</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
