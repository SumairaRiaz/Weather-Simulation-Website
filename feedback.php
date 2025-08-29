<?php
session_start();
require 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);
    $user_id = $_SESSION['user_id'];
    
    // Validate input
    $errors = [];
    if ($rating < 1 || $rating > 5) {
        $errors[] = 'Please select a valid rating';
    }
    if (empty($comment)) {
        $errors[] = 'Please enter your feedback';
    }
    
    if (empty($errors)) {
        try {
            $stmt = $db->prepare("INSERT INTO feedback (user_id, rating, comment) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $rating, $comment]);
            $success = "Thank you for your feedback!";
        } catch (PDOException $e) {
            $errors[] = "Failed to submit feedback: " . $e->getMessage();
        }
    }
}

// Get all feedback (for display)
try {
    $feedbackStmt = $db->prepare("
        SELECT f.*, u.username 
        FROM feedback f
        JOIN users u ON f.user_id = u.id
        ORDER BY f.created_at DESC
    ");
    $feedbackStmt->execute();
    $allFeedback = $feedbackStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errors[] = "Failed to load feedback: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Feedback Form</title>
  <link rel="stylesheet" href="css/feedback.css" />
  <style>
    /* Feedback styling */
    .feedback-container {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    #feedbackForm {
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    
    #feedbackForm h2 {
      margin-top: 0;
      color: #333;
      text-align: center;
    }
    
    .stars {
      display: flex;
      justify-content: center;
      margin: 20px 0;
      font-size: 2rem;
    }
    
    .star {
      cursor: pointer;
      color: #ccc;
      transition: color 0.2s;
    }
    
    .star:hover, .star.active {
      color: #ffc107;
    }
    
    #comment {
      width: 100%;
      min-height: 150px;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      resize: vertical;
      margin-bottom: 15px;
    }
    
    button[type="submit"] {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      display: block;
      margin: 0 auto;
      transition: background 0.3s;
    }
    
    button[type="submit"]:hover {
      background: #45a049;
    }
    
    .feedback-list {
      margin-top: 30px;
    }
    
    .feedback-item {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 15px;
    }
    
    .feedback-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      font-weight: bold;
    }
    
    .feedback-rating {
      color: #ffc107;
    }
    
    .feedback-user {
      color: #333;
    }
    
    .feedback-date {
      color: #777;
      font-size: 0.9em;
    }
    
    .feedback-comment {
      color: #555;
      line-height: 1.5;
    }
    
    .alert {
      padding: 10px 15px;
      margin-bottom: 20px;
      border-radius: 4px;
    }
    
    .alert-success {
      background: #dff0d8;
      color: #3c763d;
    }
    
    .alert-error {
      background: #f2dede;
      color: #a94442;
    }
  </style>
</head>
<body>
  <div class="feedback-container">
    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>
    
    <form id="feedbackForm" method="POST">
      <h2>Give Your Feedback</h2>
      <input type="hidden" name="rating" id="ratingValue" value="0" required>
      <div class="stars">
        <span class="star" data-value="1">★</span>
        <span class="star" data-value="2">★</span>
        <span class="star" data-value="3">★</span>
        <span class="star" data-value="4">★</span>
        <span class="star" data-value="5">★</span>
      </div>
      <textarea id="comment" name="comment" placeholder="Write your feedback..." required></textarea>
      <button type="submit">Submit</button>
    </form>

    <div id="feedbackList" class="feedback-list">
      <h3>Recent Feedback</h3>
      <?php if (!empty($allFeedback)): ?>
        <?php foreach ($allFeedback as $feedback): ?>
          <div class="feedback-item">
            <div class="feedback-header">
              <span class="feedback-user"><?= htmlspecialchars($feedback['username']) ?></span>
              <span class="feedback-rating">
                <?= str_repeat('★', $feedback['rating']) . str_repeat('☆', 5 - $feedback['rating']) ?>
              </span>
            </div>
            <div class="feedback-date">
              <?= date('M j, Y g:i a', strtotime($feedback['created_at'])) ?>
            </div>
            <div class="feedback-comment">
              <?= nl2br(htmlspecialchars($feedback['comment'])) ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No feedback yet. Be the first to share!</p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const stars = document.querySelectorAll('.star');
      const ratingInput = document.getElementById('ratingValue');
      
      // Star rating functionality
      stars.forEach(star => {
        star.addEventListener('click', function() {
          const value = parseInt(this.getAttribute('data-value'));
          ratingInput.value = value;
          
          stars.forEach(s => {
            s.classList.toggle('active', parseInt(s.getAttribute('data-value')) <= value);
          });
        });
      });
      
      // Form submission with validation
      const form = document.getElementById('feedbackForm');
      form.addEventListener('submit', function(e) {
        if (parseInt(ratingInput.value) < 1) {
          e.preventDefault();
          alert('Please select a rating');
        }
      });
    });
  </script>
</body>
</html>