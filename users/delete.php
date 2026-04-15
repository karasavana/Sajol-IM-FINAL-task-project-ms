<?php
/**
 * Delete User Page
 * 
 * Confirmation page before deletion
 */
require_once __DIR__ . '/../config/db.php';

$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = null;

// Fetch user
if ($userId > 0) {
    $stmt = $pdo->prepare("SELECT user_id, username FROM users WHERE user_id = :id");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();
}

if (!$user) {
    header('Location: /task-project management system/users/index.php');
    exit;
}

// Handle confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
        try {
            // Delete user
            $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);
            
            // Redirect to list
            header('Location: /task-project management system/users/index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Could not delete user. Please try again.';
        }
    } elseif (isset($_POST['confirm']) && $_POST['confirm'] === 'no') {
        header('Location: /task-project management system/users/index.php');
        exit;
    }
}

$pageTitle = 'Delete User';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="confirmation-container">
    <h2>Delete User</h2>
    <p>Are you sure you want to delete the following user?</p>
    <p class="record-name"><?php echo htmlspecialchars($user['username']); ?></p>
    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 1rem;">This action cannot be undone.</p>
    
    <form method="POST" class="confirmation-buttons">
        <button type="submit" name="confirm" value="yes" class="btn btn-delete">Delete</button>
        <button type="submit" name="confirm" value="no" class="btn btn-secondary">Cancel</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
