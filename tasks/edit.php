<?php
/**
 * Edit Task Page
 * 
 * Form to edit an existing task
 */
require_once __DIR__ . '/../config/db.php';

$errors = [];
$taskId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$task = null;

// Fetch task
if ($taskId > 0) {
    $stmt = $pdo->prepare("SELECT task_id, task_name, milestone_id, assigned_to, status FROM tasks WHERE task_id = :id");
    $stmt->execute([':id' => $taskId]);
    $task = $stmt->fetch();
}

if (!$task) {
    header('Location: /task-project management system/tasks/index.php');
    exit;
}

// Fetch all milestones for milestone dropdown
$stmt = $pdo->prepare("SELECT milestone_id, milestone_name FROM milestones ORDER BY milestone_name");
$stmt->execute();
$milestones = $stmt->fetchAll();

// Fetch all users for assigned_to dropdown
$stmt = $pdo->prepare("SELECT user_id, username FROM users ORDER BY username");
$stmt->execute();
$users = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize inputs
    $taskName = isset($_POST['task_name']) ? trim($_POST['task_name']) : '';
    $milestoneId = isset($_POST['milestone_id']) ? (int)$_POST['milestone_id'] : null;
    $assignedTo = isset($_POST['assigned_to']) ? (int)$_POST['assigned_to'] : null;
    $status = isset($_POST['status']) ? $_POST['status'] : 'todo';
    
    // Validation
    if (empty($taskName)) {
        $errors[] = 'Task name is required.';
    } elseif (strlen($taskName) < 3) {
        $errors[] = 'Task name must be at least 3 characters.';
    }
    
    if ($milestoneId === null || $milestoneId <= 0) {
        $errors[] = 'Milestone selection is required.';
    } else {
        // Verify milestone exists
        $stmt = $pdo->prepare("SELECT milestone_id FROM milestones WHERE milestone_id = :id");
        $stmt->execute([':id' => $milestoneId]);
        if (!$stmt->fetch()) {
            $errors[] = 'Invalid milestone selected.';
        }
    }
    
    if ($assignedTo !== null && $assignedTo > 0) {
        // Verify user exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE user_id = :id");
        $stmt->execute([':id' => $assignedTo]);
        if (!$stmt->fetch()) {
            $errors[] = 'Invalid user selected.';
        }
    } else {
        $assignedTo = null;
    }
    
    if (!in_array($status, ['todo', 'in_progress', 'done'])) {
        $errors[] = 'Invalid status selected.';
    }
    
    // Update task if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE tasks 
                SET task_name = :task_name, milestone_id = :milestone_id, assigned_to = :assigned_to, status = :status
                WHERE task_id = :id
            ");
            $stmt->execute([
                ':task_name' => $taskName,
                ':milestone_id' => $milestoneId,
                ':assigned_to' => $assignedTo,
                ':status' => $status,
                ':id' => $taskId
            ]);
            header('Location: /task-project management system/tasks/index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Edit Task';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="form-container">
    <h2 style="margin-bottom: 1.5rem;">Edit Task</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>Errors:</strong>
            <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="task_name">Task Name</label>
            <input 
                type="text" 
                id="task_name" 
                name="task_name" 
                value="<?php echo htmlspecialchars($_POST['task_name'] ?? $task['task_name']); ?>"
                required
            >
        </div>
        
        <div class="form-group">
            <label for="milestone_id">Milestone</label>
            <select id="milestone_id" name="milestone_id" required>
                <option value="">Select Milestone</option>
                <?php foreach ($milestones as $milestone): ?>
                    <option value="<?php echo htmlspecialchars($milestone['milestone_id']); ?>" 
                        <?php echo ($_POST['milestone_id'] ?? $task['milestone_id']) == $milestone['milestone_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($milestone['milestone_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="assigned_to">Assigned To</label>
            <select id="assigned_to" name="assigned_to">
                <option value="">Select User (optional)</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?php echo htmlspecialchars($user['user_id']); ?>" 
                        <?php echo ($_POST['assigned_to'] ?? $task['assigned_to']) == $user['user_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user['username']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="todo" <?php echo ($_POST['status'] ?? $task['status']) === 'todo' ? 'selected' : ''; ?>>To Do</option>
                <option value="in_progress" <?php echo ($_POST['status'] ?? $task['status']) === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                <option value="done" <?php echo ($_POST['status'] ?? $task['status']) === 'done' ? 'selected' : ''; ?>>Done</option>
            </select>
        </div>
        
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Update Task</button>
            <a href="/task-project management system/tasks/index.php" class="btn btn-secondary btn-cancel">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
