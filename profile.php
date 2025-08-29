<?php
session_start();
require 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user data
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Handle feedback submission/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);
    
    // Check if user already has feedback
    $checkStmt = $db->prepare("SELECT id FROM feedback WHERE user_id = ?");
    $checkStmt->execute([$user_id]);
    
    if ($checkStmt->rowCount() > 0) {
        // Update existing feedback
        $stmt = $db->prepare("UPDATE feedback SET rating = ?, comment = ? WHERE user_id = ?");
        $stmt->execute([$rating, $comment, $user_id]);
        $message = "Feedback updated successfully!";
    } else {
        // Insert new feedback
        $stmt = $db->prepare("INSERT INTO feedback (user_id, rating, comment) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $rating, $comment]);
        $message = "Feedback submitted successfully!";
    }
}

// Get user's feedback
$feedbackStmt = $db->prepare("SELECT * FROM feedback WHERE user_id = ?");
$feedbackStmt->execute([$user_id]);
$userFeedback = $feedbackStmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/png" href="img/icon.png" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/profile.css" />
  <title>Profile</title>
  <style>
    /* Add these styles to your profile.css */
    .feedback-section {
      margin-top: 30px;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    #feedbackForm {
      margin-bottom: 30px;
    }
    
    .stars {
      display: flex;
      justify-content: center;
      margin: 15px 0;
      font-size: 1.5rem;
    }
    
    .star {
      cursor: pointer;
      color: #ccc;
      transition: color 0.2s;
      margin: 0 5px;
    }
    
    .star:hover, .star.active {
      color: #ffc107;
    }
    
    #comment {
      width: 100%;
      min-height: 100px;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
      resize: vertical;
      margin-bottom: 15px;
    }
    
    #feedbackForm button {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }
    
    #feedbackForm button:hover {
      background: #45a049;
    }
    
    .feedback-display {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 5px;
      margin-top: 20px;
    }
    
    .feedback-rating {
      color: #ffc107;
      font-size: 1.2rem;
      margin-bottom: 10px;
    }
    
    .feedback-comment {
      color: #333;
      line-height: 1.5;
    }
    
    .no-feedback {
      color: #666;
      font-style: italic;
    }
    
    .message {
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      text-align: center;
    }
    
    .success {
      background: #dff0d8;
      color: #3c763d;
    }
    
    .error {
      background: #f2dede;
      color: #a94442;
    }
  </style>
</head>
<body>
  <div class="pc">
    <!-- Navigation -->
    <nav>
      <ul>
        <li><a href="index.php"><i class="fa-solid fa-location-arrow"></i></a></li>
        <li><a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a></li>
        <li><a href="world.php"><i class="fa-solid fa-earth-americas"></i></a></li>
        <li><a href="menu.php"><i class="fa-solid fa-bars icon"></i></a></li>
      </ul>
    </nav>

    <!-- Heading -->
    <h3>My Profile</h3>

    <!-- User Profile Box -->
    <div class="return">
      <div class="box">
        <div class="profile-info">
          <h4>Welcome, <?= htmlspecialchars($username) ?></h4>
          <p>Your activity on the site will be displayed here.</p>
        </div>
        
        <?php if (isset($message)): ?>
          <div class="message success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <div class="feedback-section">
          <form id="feedbackForm" method="POST">
            <h2><?= $userFeedback ? 'Edit Your Feedback' : 'Submit Feedback' ?></h2>
            <input type="hidden" name="rating" id="ratingValue" 
                   value="<?= $userFeedback ? htmlspecialchars($userFeedback['rating']) : '0' ?>" required>
            <div class="stars">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <span class="star <?= ($userFeedback && $i <= $userFeedback['rating']) ? 'active' : '' ?>" 
                      data-value="<?= $i ?>">★</span>
              <?php endfor; ?>
            </div>
            <textarea id="comment" name="comment" placeholder="Your feedback..." required><?= 
              $userFeedback ? htmlspecialchars($userFeedback['comment']) : '' ?></textarea>
            <button type="submit"><?= $userFeedback ? 'Update Feedback' : 'Submit Feedback' ?></button>
          </form>

          <h4>Your Feedback</h4>
          <div id="feedbackDisplay" class="feedback-display">
            <?php if ($userFeedback): ?>
              <div class="feedback-rating">
                Rating: <?= str_repeat('★', $userFeedback['rating']) . str_repeat('☆', 5 - $userFeedback['rating']) ?>
              </div>
              <div class="feedback-comment">
                <?= nl2br(htmlspecialchars($userFeedback['comment'])) ?>
              </div>
              <div class="feedback-date">
                Last updated: <?= date('M j, Y g:i a', strtotime($userFeedback['created_at'])) ?>
              </div>
            <?php else: ?>
              <p class="no-feedback">You haven't submitted any feedback yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const stars = document.querySelectorAll('.star');
      const ratingInput = document.getElementById('ratingValue');
      
      // Initialize stars with current rating
      const currentRating = parseInt(ratingInput.value);
      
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
      
      // Form validation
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