<?php
session_start();
require 'db_connect.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle feedback deletion
if (isset($_GET['delete_feedback'])) {
    $feedback_id = (int)$_GET['delete_feedback'];
    $stmt = $db->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->execute([$feedback_id]);
    header("Location: admin_dashboard.php?deleted=1");
    exit();
}

// Handle delete all feedback
if (isset($_GET['delete_all_feedback'])) {
    $stmt = $db->prepare("DELETE FROM feedback");
    $stmt->execute();
    header("Location: admin_dashboard.php?all_feedback_deleted=1");
    exit();
}

// Fetch statistics
$stmt = $db->query("SELECT COUNT(*) as total_users FROM users");
$total_users = $stmt->fetch()['total_users'];

$stmt = $db->query("SELECT COUNT(*) as total_logins FROM user_logins");
$total_logins = $stmt->fetch()['total_logins'];

// Fetch all user details including email and password hash
$stmt = $db->query("SELECT id, username, email, password_hash, created_at, role FROM users ORDER BY created_at DESC");
$all_users = $stmt->fetchAll();

// Fetch recent logins with IP addresses
$stmt = $db->query("SELECT u.username, ul.login_time, ul.ip_address, ul.user_agent 
                   FROM user_logins ul
                   JOIN users u ON ul.user_id = u.id
                   ORDER BY ul.login_time DESC LIMIT 20");
$recent_logins = $stmt->fetchAll();

// Fetch today's logins
$stmt = $db->query("SELECT DISTINCT u.username, u.email, ul.login_time, ul.ip_address 
                   FROM user_logins ul
                   JOIN users u ON ul.user_id = u.id
                   WHERE DATE(ul.login_time) = CURDATE()
                   ORDER BY ul.login_time DESC");
$todays_logins = $stmt->fetchAll();

// Fetch weekly logins (last 7 days)
$stmt = $db->query("SELECT DISTINCT u.username, u.email, ul.login_time, ul.ip_address 
                   FROM user_logins ul
                   JOIN users u ON ul.user_id = u.id
                   WHERE ul.login_time >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                   ORDER BY ul.login_time DESC");
$weekly_logins = $stmt->fetchAll();

// Fetch feedback data
$stmt = $db->query("SELECT f.id, f.rating, f.comment, f.created_at, u.username, u.id as user_id
                   FROM feedback f
                   JOIN users u ON f.user_id = u.id
                   ORDER BY f.created_at DESC");
$feedback = $stmt->fetchAll();

// Calculate average rating and percentage
$stmt = $db->query("SELECT AVG(rating) as avg_rating FROM feedback");
$avg_rating_result = $stmt->fetch();
$avg_rating = round($avg_rating_result['avg_rating'], 1);
$avg_rating_percentage = round(($avg_rating / 5) * 100, 1);

// Success messages
$success_message = '';
if (isset($_GET['deleted'])) {
    $success_message = 'Feedback deleted successfully!';
} elseif (isset($_GET['all_feedback_deleted'])) {
    $success_message = 'All feedback deleted successfully!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        /* ... (keep all your existing styles the same) ... */
        body {

            background: url('https://img.freepik.com/free-photo/white-cloud-blue-sky-sea_74190-4488.jpg?ga=GA1.1.2127478490.1731736337&semt=ais_hybrid&w=740') no-repeat center center fixed;
    background-size: cover;
    font-family: Arial, sans-serif;
    color: var(--font-color-main);


            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .dashboard {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            margin-top: 0;
            color: #555;
        }
        .stat-card .value {
            font-size: 2.5em;
            font-weight: bold;
            color: #4285f4;
            margin: 10px 0;
        }
        .stat-card .sub-value {
            font-size: 1.2em;
            color: #666;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .rating {
            color: #FFD700;
            font-weight: bold;
        }
        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 0.9em;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        .danger-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            margin-bottom: 20px;
        }
        .danger-btn:hover {
            background: #c82333;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .password-hash {
            font-family: monospace;
            font-size: 0.8em;
            word-break: break-all;
        }
        .ip-address {
            font-family: monospace;
        }
        .user-agent {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .tab-container {
            margin-bottom: 20px;
        }
        .tab-buttons {
            display: flex;
            border-bottom: 1px solid #ddd;
            flex-wrap: wrap;
        }
        .tab-btn {
            padding: 10px 20px;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            border-radius: 4px 4px 0 0;
            margin-right: 5px;
            margin-bottom: 5px;
        }
        .tab-btn.active {
            background: #4285f4;
            color: white;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .progress-container {
            width: 100%;
            background-color: #e0e0e0;
            border-radius: 4px;
            margin-top: 5px;
        }
        .progress-bar {
            height: 20px;
            background-color: #4CAF50;
            border-radius: 4px;
            text-align: center;
            line-height: 20px;
            color: white;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <form action="logout.php" method="post">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>

        <?php if ($success_message): ?>
            <div class="success-message"><?= htmlspecialchars($success_message) ?></div>
        <?php endif; ?>

        <div class="stats">
            <!-- ... (keep your existing stats cards the same) ... -->
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="value"><?= $total_users ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Logins</h3>
                <div class="value"><?= $total_logins ?></div>
            </div>
            <div class="stat-card">
                <h3>Average Rating</h3>
                <div class="value"><?= $avg_rating ?>/5</div>
                <div class="sub-value"><?= $avg_rating_percentage ?>%</div>
                <div class="progress-container">
                    <div class="progress-bar" style="width: <?= $avg_rating_percentage ?>%">
                        <?= $avg_rating_percentage ?>%
                    </div>
                </div>
            </div>
            <!-- <div class="stat-card">
                <h3>Admin Privileges</h3>
                <div class="value"><i class="fas fa-shield-alt"></i></div>
            </div> -->
        </div>

        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="openTab(event, 'users-tab')">All Users</button>
                <button class="tab-btn" onclick="openTab(event, 'logins-tab')">Recent Logins</button>
                <button class="tab-btn" onclick="openTab(event, 'today-tab')">Today's Logins</button>
                <button class="tab-btn" onclick="openTab(event, 'weekly-tab')">Weekly Logins</button>
                <button class="tab-btn" onclick="openTab(event, 'feedback-tab')">User Feedback</button>
            </div>

            <div id="users-tab" class="tab-content active">
                <div class="table-container">
                    <h2>All Users</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Password Hash</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <!-- <th>Actions</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td class="password-hash" title="<?= htmlspecialchars($user['password_hash']) ?>">
                                    <?= substr(htmlspecialchars($user['password_hash']), 0, 20) ?>...
                                </td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                                <td><?= htmlspecialchars($user['created_at']) ?></td>
                                <td>
                                    <!-- <button class="action-btn delete-btn" 
                                            onclick="confirmDeleteUser(<?= $user['id'] ?>, '<?= htmlspecialchars(addslashes($user['username'])) ?>')">
                                        Delete
                                    </button> -->
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ... (keep your other tabs the same) ... -->
             
            <div id="logins-tab" class="tab-content">
                <div class="table-container">
                    <h2>Recent Logins (Last 20)</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Login Time</th>
                                <th>IP Address</th>
                                <th>User Agent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_logins as $login): ?>
                            <tr>
                                <td><?= htmlspecialchars($login['username']) ?></td>
                                <td><?= htmlspecialchars($login['login_time']) ?></td>
                                <td class="ip-address"><?= htmlspecialchars($login['ip_address']) ?></td>
                                <td class="user-agent" title="<?= htmlspecialchars($login['user_agent']) ?>">
                                    <?= htmlspecialchars($login['user_agent']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="today-tab" class="tab-content">
                <div class="table-container">
                    <h2>Today's Logins</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Login Time</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todays_logins as $login): ?>
                            <tr>
                                <td><?= htmlspecialchars($login['username']) ?></td>
                                <td><?= htmlspecialchars($login['email']) ?></td>
                                <td><?= htmlspecialchars($login['login_time']) ?></td>
                                <td class="ip-address"><?= htmlspecialchars($login['ip_address']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($todays_logins)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No logins today</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="weekly-tab" class="tab-content">
                <div class="table-container">
                    <h2>Weekly Logins (Last 7 Days)</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Login Time</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($weekly_logins as $login): ?>
                            <tr>
                                <td><?= htmlspecialchars($login['username']) ?></td>
                                <td><?= htmlspecialchars($login['email']) ?></td>
                                <td><?= htmlspecialchars($login['login_time']) ?></td>
                                <td class="ip-address"><?= htmlspecialchars($login['ip_address']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="feedback-tab" class="tab-content">
                <div class="table-container">
                    <h2>User Feedback</h2>
                    <button class="danger-btn" onclick="confirmDeleteAllFeedback()">Delete All Feedback</button>
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($feedback as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['username']) ?></td>
                                <td class="rating"><?= str_repeat('★', $item['rating']) . str_repeat('☆', 5 - $item['rating']) ?></td>
                                <td><?= htmlspecialchars($item['comment']) ?></td>
                                <td><?= htmlspecialchars($item['created_at']) ?></td>
                                <td>
                                    <button class="action-btn delete-btn" 
                                            onclick="confirmDeleteFeedback(<?= $item['id'] ?>)">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab functionality
        function openTab(evt, tabName) {
            const tabContents = document.getElementsByClassName("tab-content");
            for (let i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.remove("active");
            }
            
            const tabButtons = document.getElementsByClassName("tab-btn");
            for (let i = 0; i < tabButtons.length; i++) {
                tabButtons[i].classList.remove("active");
            }
            
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
        
        // Confirm before deleting user
        function confirmDeleteUser(id, username) {
            if (confirm(`Are you sure you want to delete user '${username}'?`)) {
                window.location.href = `delete_user.php?id=${id}`;
            }
        }
        
        // Confirm before deleting feedback
        function confirmDeleteFeedback(id) {
            if (confirm("Are you sure you want to delete this feedback?")) {
                window.location.href = "admin_dashboard.php?delete_feedback=" + id;
            }
        }
        
        // Confirm before deleting all feedback
        function confirmDeleteAllFeedback() {
            if (confirm("WARNING: This will delete ALL feedback!\n\nAre you absolutely sure?")) {
                window.location.href = "admin_dashboard.php?delete_all_feedback=1";
            }
        }
    </script>
</body>
</html>