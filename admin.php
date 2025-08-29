<?php
session_start();
require 'db_connect.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Get all login records
try {
    $stmt = $db->prepare("
        SELECT l.*, u.username 
        FROM user_logins l
        JOIN users u ON l.user_id = u.id
        ORDER BY l.login_time DESC
    ");
    $stmt->execute();
    $logins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Failed to fetch login records: " . $e->getMessage();
}

// Get user statistics
try {
    $statsStmt = $db->prepare("
        SELECT 
            COUNT(DISTINCT user_id) as total_users,
            COUNT(*) as total_logins,
            MAX(login_time) as last_login
        FROM user_logins
    ");
    $statsStmt->execute();
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Failed to fetch statistics: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - User Logins</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #4361ee;
      --danger: #f72585;
      --success: #4cc9f0;
      --dark: #212529;
      --light: #f8f9fa;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 0;
      color: var(--dark);
    }
    
    .admin-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 15px;
      border-bottom: 1px solid #dee2e6;
    }
    
    h1 {
      color: var(--primary);
      margin: 0;
    }
    
    .back-btn {
      background: var(--primary);
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    
    .stats-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .stat-card {
      background: white;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .stat-card h3 {
      color: #6c757d;
      margin-top: 0;
      font-size: 1rem;
    }
    
    .stat-card p {
      font-size: 1.8rem;
      margin: 10px 0 0;
      font-weight: bold;
      color: var(--primary);
    }
    
    .login-table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      border-radius: 8px;
      overflow: hidden;
    }
    
    .login-table th, 
    .login-table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #dee2e6;
    }
    
    .login-table th {
      background-color: var(--primary);
      color: white;
      font-weight: 600;
    }
    
    .login-table tr:nth-child(even) {
      background-color: #f8f9fa;
    }
    
    .login-table tr:hover {
      background-color: #e9ecef;
    }
    
    .status-badge {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .status-success {
      background-color: #d1fae5;
      color: #065f46;
    }
    
    .status-failure {
      background-color: #fee2e2;
      color: #b91c1c;
    }
    
    .ip-address {
      font-family: monospace;
    }
    
    .pagination {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      gap: 5px;
    }
    
    .pagination button {
      padding: 8px 12px;
      border: 1px solid #dee2e6;
      background: white;
      cursor: pointer;
      border-radius: 4px;
    }
    
    .pagination button.active {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
    }
    
    .error-message {
      background: var(--danger);
      color: white;
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    
    @media (max-width: 768px) {
      .login-table {
        display: block;
        overflow-x: auto;
      }
      
      .stats-cards {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="admin-container">
    <header>
      <h1><i class="fas fa-user-shield"></i> User Login Activity</h1>
      <a href="index.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back
      </a>
    </header>
    
    <?php if (isset($error)): ?>
      <div class="error-message">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>
    
    <div class="stats-cards">
      <div class="stat-card">
        <h3>Total Users</h3>
        <p><?= htmlspecialchars($stats['total_users'] ?? 0) ?></p>
      </div>
      <div class="stat-card">
        <h3>Total Logins</h3>
        <p><?= htmlspecialchars($stats['total_logins'] ?? 0) ?></p>
      </div>
      <div class="stat-card">
        <h3>Last Login</h3>
        <p>
          <?= $stats['last_login'] ? date('M j, Y', strtotime($stats['last_login'])) : 'Never' ?>
        </p>
      </div>
    </div>
    
    <div class="table-responsive">
      <table class="login-table">
        <thead>
          <tr>
            <th>User</th>
            <th>Login Time</th>
            <th>IP Address</th>
            <th>Device</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($logins as $login): ?>
            <tr>
              <td><?= htmlspecialchars($login['username']) ?></td>
              <td><?= date('M j, Y H:i', strtotime($login['login_time'])) ?></td>
              <td class="ip-address"><?= htmlspecialchars($login['ip_address']) ?></td>
              <td><?= htmlspecialchars($login['user_agent']) ?></td>
              <td>
                <span class="status-badge status-<?= $login['success'] ? 'success' : 'failure' ?>">
                  <?= $login['success'] ? 'Success' : 'Failed' ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($logins)): ?>
            <tr>
              <td colspan="5" style="text-align: center;">No login records found</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    
    <!-- Simple pagination (would need server-side implementation) -->
    <div class="pagination">
      <button disabled>Previous</button>
      <button class="active">1</button>
      <button>2</button>
      <button>3</button>
      <button>Next</button>
    </div>
  </div>
</body>
</html>