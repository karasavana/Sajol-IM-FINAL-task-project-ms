<?php
/**
 * Navigation Sidebar
 * 
 * Left sidebar with app logo and navigation links
 */
?>
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <h2>ProTrack</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="/task-project management system/dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                            <span class="nav-icon">D</span>
                            <span class="nav-label">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="/task-project management system/projects/index.php" class="nav-link <?php echo in_array(basename(dirname($_SERVER['PHP_SELF'])), ['projects']) ? 'active' : ''; ?>">
                            <span class="nav-icon">P</span>
                            <span class="nav-label">Projects</span>
                        </a>
                    </li>
                    <li>
                        <a href="/task-project management system/milestones/index.php" class="nav-link <?php echo in_array(basename(dirname($_SERVER['PHP_SELF'])), ['milestones']) ? 'active' : ''; ?>">
                            <span class="nav-icon">M</span>
                            <span class="nav-label">Milestones</span>
                        </a>
                    </li>
                    <li>
                        <a href="/task-project management system/tasks/index.php" class="nav-link <?php echo in_array(basename(dirname($_SERVER['PHP_SELF'])), ['tasks']) ? 'active' : ''; ?>">
                            <span class="nav-icon">T</span>
                            <span class="nav-label">Tasks</span>
                        </a>
                    </li>
                    <li>
                        <a href="/task-project management system/users/index.php" class="nav-link <?php echo in_array(basename(dirname($_SERVER['PHP_SELF'])), ['users']) ? 'active' : ''; ?>">
                            <span class="nav-icon">U</span>
                            <span class="nav-label">Users</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
