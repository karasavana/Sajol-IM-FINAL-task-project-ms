<?php
/**
 * Delete Project Page
 * 
 * Confirmation page before deletion
 */
require_once __DIR__ . '/../config/db.php';

$projectId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project = null;

// Fetch project
if ($projectId > 0) {
    $stmt = $pdo->prepare("SELECT project_id, project_name FROM projects WHERE project_id = :id");
    $stmt->execute([':id' => $projectId]);
    $project = $stmt->fetch();
}

if (!$project) {
    header('Location: /task-project management system/projects/index.php');
    exit;
}

// Handle confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
        try {
            // Delete associated milestones and tasks will cascade
            $stmt = $pdo->prepare("DELETE FROM projects WHERE project_id = :id");
            $stmt->execute([':id' => $projectId]);
            
            header('Location: /task-project management system/projects/index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Could not delete project. Please try again.';
        }
    } elseif (isset($_POST['confirm']) && $_POST['confirm'] === 'no') {
        header('Location: /task-project management system/projects/index.php');
        exit;
    }
}

$pageTitle = 'Delete Project';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="confirmation-container">
    <h2>Delete Project</h2>
    <p>Are you sure you want to delete the following project?</p>
    <p class="record-name"><?php echo htmlspecialchars($project['project_name']); ?></p>
    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 1rem;">This will also delete all associated milestones and tasks.</p>
    
    <form method="POST" class="confirmation-buttons">
        <button type="submit" name="confirm" value="yes" class="btn btn-delete">Delete</button>
        <button type="submit" name="confirm" value="no" class="btn btn-secondary">Cancel</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
