<?php
/**
 * Delete Task Page
 * 
 * Confirmation page before deletion
 */
require_once __DIR__ . '/../config/db.php';

$taskId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$task = null;

// Fetch task
if ($taskId > 0) {
    $stmt = $pdo->prepare("SELECT task_id, task_name FROM tasks WHERE task_id = :id");
    $stmt->execute([':id' => $taskId]);
    $task = $stmt->fetch();
}

if (!$task) {
    header('Location: /task-project management system/tasks/index.php');
    exit;
}

// Handle confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
        try {
            // Delete task
            $stmt = $pdo->prepare("DELETE FROM tasks WHERE task_id = :id");
            $stmt->execute([':id' => $taskId]);
            
            header('Location: /task-project management system/tasks/index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Could not delete task. Please try again.';
        }
    } elseif (isset($_POST['confirm']) && $_POST['confirm'] === 'no') {
        header('Location: /task-project management system/tasks/index.php');
        exit;
    }
}

$pageTitle = 'Delete Task';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="confirmation-container">
    <h2>Delete Task</h2>
    <p>Are you sure you want to delete the following task?</p>
    <p class="record-name"><?php echo htmlspecialchars($task['task_name']); ?></p>
    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 1rem;">This action cannot be undone.</p>
    
    <form method="POST" class="confirmation-buttons">
        <button type="submit" name="confirm" value="yes" class="btn btn-delete">Delete</button>
        <button type="submit" name="confirm" value="no" class="btn btn-secondary">Cancel</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
