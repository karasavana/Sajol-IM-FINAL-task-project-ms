<?php
/**
 * Edit User Page
 * 
 * Form to edit an existing user
 */
require_once __DIR__ . '/../config/db.php';

$errors = [];
$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = null;

// Fetch user
if ($userId > 0) {
    $stmt = $pdo->prepare("SELECT user_id, username, email, role FROM users WHERE user_id = :id");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();
}

if (!$user) {
    header('Location: /task-project management system/users/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize inputs
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $role = isset($_POST['role']) ? $_POST['role'] : 'member';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Validation
    if (empty($username)) {
        $errors[] = 'Username is required.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }
    
    if (!in_array($role, ['admin', 'member'])) {
        $errors[] = 'Invalid role selected.';
    }
    
    // Check if username/email changed and if new one exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("
            SELECT user_id FROM users 
            WHERE (username = :username OR email = :email) 
            AND user_id != :id
        ");
        $stmt->execute([':username' => $username, ':email' => $email, ':id' => $userId]);
        if ($stmt->fetch()) {
            $errors[] = 'Username or email already exists.';
        }
    }
    
    // Update user if no errors
    if (empty($errors)) {
        try {
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $errors[] = 'Password must be at least 6 characters.';
                } elseif ($password !== $confirmPassword) {
                    $errors[] = 'Passwords do not match.';
                } else {
                    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("
                        UPDATE users 
                        SET username = :username, email = :email, role = :role, password_hash = :password_hash
                        WHERE user_id = :id
                    ");
                    $stmt->execute([
                        ':username' => $username,
                        ':email' => $email,
                        ':role' => $role,
                        ':password_hash' => $passwordHash,
                        ':id' => $userId
                    ]);
                }
            } else {
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET username = :username, email = :email, role = :role
                    WHERE user_id = :id
                ");
                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':role' => $role,
                    ':id' => $userId
                ]);
            }
            
            if (empty($errors)) {
                header('Location: /task-project management system/users/index.php');
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Edit User';
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/nav.php'; ?>

<div class="form-container">
    <h2 style="margin-bottom: 1.5rem;">Edit User</h2>
    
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
            <label for="username">Username</label>
            <input 
                type="text" 
                id="username" 
                name="username" 
                value="<?php echo htmlspecialchars($_POST['username'] ?? $user['username']); ?>"
                required
            >
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']); ?>"
                required
            >
        </div>
        
        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="member" <?php echo ($_POST['role'] ?? $user['role']) === 'member' ? 'selected' : ''; ?>>Member</option>
                <option value="admin" <?php echo ($_POST['role'] ?? $user['role']) === 'admin' ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="password">New Password (leave blank to keep current)</label>
            <input 
                type="password" 
                id="password" 
                name="password"
            >
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input 
                type="password" 
                id="confirm_password" 
                name="confirm_password"
            >
        </div>
        
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="/task-project management system/users/index.php" class="btn btn-secondary btn-cancel">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
