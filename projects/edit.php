<?php
/**
 * Edit Project Page
 * 
 * Form to edit an existing project
 */
require_once __DIR__ . '/../config/db.php';

$errors = [];
$projectId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project = null;

// Fetch project
if ($projectId > 0) {
    $stmt = $pdo->prepare("SELECT project_id, project_name, description, owner_id, status FROM projects WHERE project_id = :id");
    $stmt->execute([':id' => $projectId]);
    $project = $stmt->fetch();
}

if (!$project) {
    header('Location: /task-project management system/projects/index.php');
    exit;
}

// Fetch all users for owner dropdown
$stmt = $pdo->prepare("SELECT user_id, username FROM users ORDER BY username");
$stmt->execute();
$users = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize inputs
    $projectName = isset($_POST['project_name']) ? trim($_POST['project_name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $ownerId = isset($_POST['owner_id']) ? (int)$_POST['owner_id'] : null;
    $status = isset($_POST['status']) ? $_POST['status'] : 'active';
    
    // Validation
    if (empty($projectName)) {
        $errors[] = 'Project name is required.';
    } elseif (strlen($projectName) < 3) {
        $errors[] = 'Project name must be at least 3 characters.';
    }
    
    if (!in_array($status, ['active', 'on_hold', 'completed'])) {
        $errors[] = 'Invalid status selected.';
    }
    
    if ($ownerId !== null && $ownerId > 0) {
        // Verify owner exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE user_id = :id");
        $stmt->execute([':id' => $ownerId]);
        if (!$stmt->fetch()) {
            $errors[] = 'Invalid owner selected.';
        }
    } else {
        $ownerId = null;
    }
    
    // Update project if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE projects 
                SET project_name = :project_name, description = :description, owner_id = :owner_id, status = :status
                WHERE project_id = :id
            ");
            $stmt->execute([
                ':project_name' => $projectName,
                ':description' => $description,
                ':owner_id' => $ownerId,
                ':status' => $status,
                ':id' => $projectId
            ]);
            header('Location: /task-project management system/projects/index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Edit Project';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="form-container">
    <h2 style="margin-bottom: 1.5rem;">Edit Project</h2>
    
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
            <label for="project_name">Project Name</label>
            <input 
                type="text" 
                id="project_name" 
                name="project_name" 
                value="<?php echo htmlspecialchars($_POST['project_name'] ?? $project['project_name']); ?>"
                required
            >
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea 
                id="description" 
                name="description"
            ><?php echo htmlspecialchars($_POST['description'] ?? $project['description']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="owner_id">Owner</label>
            <select id="owner_id" name="owner_id">
                <option value="">Select Owner (optional)</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?php echo htmlspecialchars($user['user_id']); ?>" 
                        <?php echo ($_POST['owner_id'] ?? $project['owner_id']) == $user['user_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user['username']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo ($_POST['status'] ?? $project['status']) === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="on_hold" <?php echo ($_POST['status'] ?? $project['status']) === 'on_hold' ? 'selected' : ''; ?>>On Hold</option>
                <option value="completed" <?php echo ($_POST['status'] ?? $project['status']) === 'completed' ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>
        
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Update Project</button>
            <a href="/task-project management system/projects/index.php" class="btn btn-secondary btn-cancel">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
