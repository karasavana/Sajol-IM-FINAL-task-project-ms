<?php
/**
 * Delete Milestone Page
 * 
 * Confirmation page before deletion
 */
require_once __DIR__ . '/../config/db.php';

$milestoneId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$milestone = null;

// Fetch milestone
if ($milestoneId > 0) {
    $stmt = $pdo->prepare("SELECT milestone_id, milestone_name FROM milestones WHERE milestone_id = :id");
    $stmt->execute([':id' => $milestoneId]);
    $milestone = $stmt->fetch();
}

if (!$milestone) {
    header('Location: /task-project management system/milestones/index.php');
    exit;
}

// Handle confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
        try {
            // Delete milestone (tasks will cascade delete based on foreign key)
            $stmt = $pdo->prepare("DELETE FROM milestones WHERE milestone_id = :id");
            $stmt->execute([':id' => $milestoneId]);
            
            header('Location: /task-project management system/milestones/index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Could not delete milestone. Please try again.';
        }
    } elseif (isset($_POST['confirm']) && $_POST['confirm'] === 'no') {
        header('Location: /task-project management system/milestones/index.php');
        exit;
    }
}

$pageTitle = 'Delete Milestone';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="confirmation-container">
    <h2>Delete Milestone</h2>
    <p>Are you sure you want to delete the following milestone?</p>
    <p class="record-name"><?php echo htmlspecialchars($milestone['milestone_name']); ?></p>
    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 1rem;">This will also delete all associated tasks.</p>
    
    <form method="POST" class="confirmation-buttons">
        <button type="submit" name="confirm" value="yes" class="btn btn-delete">Delete</button>
        <button type="submit" name="confirm" value="no" class="btn btn-secondary">Cancel</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
