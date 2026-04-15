<?php
/**
 * Create Project Page
 * 
 * Form to add a new project
 */
require_once __DIR__ . '/../config/db.php';

$errors = [];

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
    
    // Insert project if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO projects (project_name, description, owner_id, status)
                VALUES (:project_name, :description, :owner_id, :status)
            ");
            $stmt->execute([
                ':project_name' => $projectName,
                ':description' => $description,
                ':owner_id' => $ownerId,
                ':status' => $status
            ]);
            header('Location: /task-project management system/projects/index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Create Project';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="form-container">
    <h2 style="margin-bottom: 1.5rem;">Create New Project</h2>
    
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
                value="<?php echo htmlspecialchars($_POST['project_name'] ?? ''); ?>"
                required
            >
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea 
                id="description" 
                name="description"
            ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="owner_id">Owner</label>
            <select id="owner_id" name="owner_id">
                <option value="">Select Owner (optional)</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?php echo htmlspecialchars($user['user_id']); ?>" 
                        <?php echo (isset($_POST['owner_id']) && $_POST['owner_id'] == $user['user_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user['username']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo ($_POST['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="on_hold" <?php echo ($_POST['status'] ?? 'active') === 'on_hold' ? 'selected' : ''; ?>>On Hold</option>
                <option value="completed" <?php echo ($_POST['status'] ?? 'active') === 'completed' ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>
        
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Create Project</button>
            <a href="/task-project management system/projects/index.php" class="btn btn-secondary btn-cancel">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
