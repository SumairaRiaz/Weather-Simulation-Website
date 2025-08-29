document.addEventListener("DOMContentLoaded", function () {
    
    function displayFeedbacks() {
        const feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
        feedbackList.innerHTML = ""; // Clear the current feedback list

        feedbacks.forEach((f, index) => {
            const isCurrentUser = f.name.toLowerCase() === username.toLowerCase();

            if (isCurrentUser) {
                const feedbackItem = document.createElement("div");
                feedbackItem.className = "feedback-item";

                feedbackItem.innerHTML = `
                    <div class="feedback-header">
                        <span class="feedback-name">${f.name}</span>
                        <span class="display-star">${'★'.repeat(f.rating)}${'☆'.repeat(5 - f.rating)}</span>
                        <span class="feedback-time">${f.time}</span>
                    </div>
                    <div class="feedback-comment">${f.comment}</div>
                    <div class="feedback-actions">
                        <button class="edit-btn" data-index="${index}">Edit</button>
                        <button class="delete-btn" data-index="${index}">Delete</button>
                    </div>
                `;

                feedbackList.appendChild(feedbackItem);
            }
        });

        // Add event listeners after all feedback items are created
        addEventListeners();
    }

    // Function to add event listeners
    function addEventListeners() {
        // Delete functionality
        document.querySelectorAll(".delete-btn").forEach((btn) => {
            btn.addEventListener("click", function () {
                const index = this.getAttribute("data-index");
                let feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
                
                // Confirm before deleting
                if (confirm("Are you sure you want to delete this feedback?")) {
                    feedbacks.splice(index, 1);
                    localStorage.setItem("feedbacks", JSON.stringify(feedbacks));
                    displayFeedbacks();
                }
            });
        });

        // Edit functionality
        document.querySelectorAll(".edit-btn").forEach((btn) => {
            btn.addEventListener("click", function () {
                const index = this.getAttribute("data-index");
                const feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
                const feedback = feedbacks[index];

                if (feedback.name.toLowerCase() !== username.toLowerCase()) {
                    alert("You can only edit your own feedback.");
                    return;
                }

                document.getElementById("comment").value = feedback.comment;
                highlightStars(feedback.rating);
                document.getElementById("feedbackForm").setAttribute("data-editing-index", index);
            });
        });
    }

    // Function to highlight stars based on the rating
    function highlightStars(rating) {
        const stars = document.querySelectorAll(".star");
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.add("filled");
            } else {
                star.classList.remove("filled");
            }
        });
    }

    // Handle the form submission for editing feedback
    document.getElementById("feedbackForm").addEventListener("submit", function (event) {
        event.preventDefault();

        const editingIndex = this.getAttribute("data-editing-index");
        const comment = document.getElementById("comment").value;
        const selectedRating = Array.from(document.querySelectorAll(".star")).filter(star => star.classList.contains("filled")).length;

        if (editingIndex !== null) {
            let feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
            feedbacks[editingIndex].comment = comment;
            feedbacks[editingIndex].rating = selectedRating;
            localStorage.setItem("feedbacks", JSON.stringify(feedbacks));
            displayFeedbacks();
            document.getElementById("feedbackForm").removeAttribute("data-editing-index");
            document.getElementById("comment").value = '';
            resetStars();
        }
    });

    // Reset the stars after submission
    function resetStars() {
        const stars = document.querySelectorAll(".star");
        stars.forEach(star => star.classList.remove("filled"));
    }

    // Add click events to the stars for selecting the rating
    document.querySelectorAll(".star").forEach((star) => {
        star.addEventListener("click", function () {
            const selectedRating = parseInt(this.getAttribute("data-value"));
            highlightStars(selectedRating);
        });
    });

    displayFeedbacks(); // Initial call to display feedbacks when the page loads
});