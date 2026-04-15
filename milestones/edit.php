<?php
/**
 * Edit Milestone Page
 * 
 * Form to edit an existing milestone
 */
require_once __DIR__ . '/../config/db.php';

$errors = [];
$milestoneId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$milestone = null;

// Fetch milestone
if ($milestoneId > 0) {
    $stmt = $pdo->prepare("SELECT milestone_id, milestone_name, project_id, due_date, status FROM milestones WHERE milestone_id = :id");
    $stmt->execute([':id' => $milestoneId]);
    $milestone = $stmt->fetch();
}

if (!$milestone) {
    header('Location: /task-project management system/milestones/index.php');
    exit;
}

// Fetch all projects for project dropdown
$stmt = $pdo->prepare("SELECT project_id, project_name FROM projects ORDER BY project_name");
$stmt->execute();
$projects = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize inputs
    $milestoneName = isset($_POST['milestone_name']) ? trim($_POST['milestone_name']) : '';
    $projectId = isset($_POST['project_id']) ? (int)$_POST['project_id'] : null;
    $dueDate = isset($_POST['due_date']) ? $_POST['due_date'] : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'pending';
    
    // Validation
    if (empty($milestoneName)) {
        $errors[] = 'Milestone name is required.';
    } elseif (strlen($milestoneName) < 3) {
        $errors[] = 'Milestone name must be at least 3 characters.';
    }
    
    if (empty($dueDate)) {
        $errors[] = 'Due date is required.';
    } else {
        $dueDateObj = DateTime::createFromFormat('Y-m-d', $dueDate);
        if (!$dueDateObj || $dueDateObj->format('Y-m-d') !== $dueDate) {
            $errors[] = 'Invalid date format.';
        }
    }
    
    if ($projectId === null || $projectId <= 0) {
        $errors[] = 'Project selection is required.';
    } else {
        // Verify project exists
        $stmt = $pdo->prepare("SELECT project_id FROM projects WHERE project_id = :id");
        $stmt->execute([':id' => $projectId]);
        if (!$stmt->fetch()) {
            $errors[] = 'Invalid project selected.';
        }
    }
    
    if (!in_array($status, ['pending', 'in_progress', 'completed'])) {
        $errors[] = 'Invalid status selected.';
    }
    
    // Update milestone if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE milestones 
                SET milestone_name = :milestone_name, project_id = :project_id, due_date = :due_date, status = :status
                WHERE milestone_id = :id
            ");
            $stmt->execute([
                ':milestone_name' => $milestoneName,
                ':project_id' => $projectId,
                ':due_date' => $dueDate,
                ':status' => $status,
                ':id' => $milestoneId
            ]);
            header('Location: /task-project management system/milestones/index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Edit Milestone';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="form-container">
    <h2 style="margin-bottom: 1.5rem;">Edit Milestone</h2>
    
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
            <label for="milestone_name">Milestone Name</label>
            <input 
                type="text" 
                id="milestone_name" 
                name="milestone_name" 
                value="<?php echo htmlspecialchars($_POST['milestone_name'] ?? $milestone['milestone_name']); ?>"
                required
            >
        </div>
        
        <div class="form-group">
            <label for="project_id">Project</label>
            <select id="project_id" name="project_id" required>
                <option value="">Select Project</option>
                <?php foreach ($projects as $project): ?>
                    <option value="<?php echo htmlspecialchars($project['project_id']); ?>" 
                        <?php echo ($_POST['project_id'] ?? $milestone['project_id']) == $project['project_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($project['project_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="due_date">Due Date</label>
            <input 
                type="date" 
                id="due_date" 
                name="due_date" 
                value="<?php echo htmlspecialchars($_POST['due_date'] ?? $milestone['due_date']); ?>"
                required
            >
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="pending" <?php echo ($_POST['status'] ?? $milestone['status']) === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="in_progress" <?php echo ($_POST['status'] ?? $milestone['status']) === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                <option value="completed" <?php echo ($_POST['status'] ?? $milestone['status']) === 'completed' ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>
        
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Update Milestone</button>
            <a href="/task-project management system/milestones/index.php" class="btn btn-secondary btn-cancel">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
