
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("feedbackForm");
  const feedbackList = document.getElementById("feedbackList");
  const stars = document.querySelectorAll(".star");
  let selectedRating = 0;

  const currentUser = JSON.parse(localStorage.getItem("currentUser"));
  const username = currentUser?.username?.trim().toLowerCase();

  stars.forEach((star) => {
    star.addEventListener("click", () => {
      selectedRating = parseInt(star.getAttribute("data-value"));
      highlightStars(selectedRating);
    });
  });

  function highlightStars(rating) {
    stars.forEach((star) => {
      const value = parseInt(star.getAttribute("data-value"));
      star.classList.toggle("active", value <= rating);
    });
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    const comment = document.getElementById("comment").value.trim();

    if (!selectedRating || !comment) {
      alert("Please select a rating and write a comment.");
      return;
    }

    let allFeedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
    const editingIndex = form.getAttribute("data-editing-index");

    if (editingIndex !== null) {
      const index = parseInt(editingIndex);
      if (allFeedbacks[index].name.toLowerCase() !== username) {
        alert("You can only edit your own feedback.");
        return;
      }

      allFeedbacks[index] = {
        ...allFeedbacks[index],
        rating: selectedRating,
        comment,
        time: new Date().toLocaleString()
      };
      form.removeAttribute("data-editing-index");
    } else {
      allFeedbacks.push({
        name: currentUser.username,
        rating: selectedRating,
        comment,
        time: new Date().toLocaleString()
      });
    }

    localStorage.setItem("feedbacks", JSON.stringify(allFeedbacks));
    form.reset();
    selectedRating = 0;
    highlightStars(0);
    displayFeedbacks();
  });

  function displayFeedbacks() {
    const feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
    feedbackList.innerHTML = "";

    feedbacks.forEach((f, index) => {
      const isCurrentUser = f.name.toLowerCase() === username;

      const feedbackItem = document.createElement("div");
      feedbackItem.className = "feedback-item";

      feedbackItem.innerHTML = `
        <div class="feedback-header">
          <span class="feedback-name">${f.name}</span>
          <span class="display-star">${'★'.repeat(f.rating)}${'☆'.repeat(5 - f.rating)}</span>
          <span class="feedback-time">${f.time}</span>
        </div>
        <div class="feedback-comment">${f.comment}</div>
        ${isCurrentUser ? `
          <div class="feedback-actions">
            <button class="edit-btn" data-index="${index}">Edit</button>
            <button class="delete-btn" data-index="${index}">Delete</button>
          </div>` : ''
        }
      `;
      feedbackList.appendChild(feedbackItem);
    });

    document.querySelectorAll(".delete-btn").forEach((btn) => {
      btn.addEventListener("click", function () {
        const index = this.getAttribute("data-index");
        let feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
        const feedback = feedbacks[index];

        if (feedback.name.toLowerCase() !== username) {
          alert("You can only delete your own feedback.");
          return;
        }

        feedbacks.splice(index, 1);
        localStorage.setItem("feedbacks", JSON.stringify(feedbacks));
        displayFeedbacks();
      });
    });

    document.querySelectorAll(".edit-btn").forEach((btn) => {
      btn.addEventListener("click", function () {
        const index = this.getAttribute("data-index");
        const feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
        const feedback = feedbacks[index];

        if (feedback.name.toLowerCase() !== username) {
          alert("You can only edit your own feedback.");
          return;
        }

        document.getElementById("comment").value = feedback.comment;
        selectedRating = feedback.rating;
        highlightStars(selectedRating);
        form.setAttribute("data-editing-index", index);
      });
    });
  }

  displayFeedbacks();
});