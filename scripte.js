const notifBtn = document.getElementById("notifBtn");
const notificationPanel = document.getElementById("notificationPanel");

notifBtn.addEventListener("click", (e) => {
  e.stopPropagation();
  notificationPanel.classList.toggle("active");
  loadNotifications();
});

function closePanel() {
  notificationPanel.classList.remove("active");
}

function loadNotifications() {
  fetch("get_notifications.php")
    .then(response => response.json())
    .then(data => {
      const notificationDetails = document.getElementById("notificationDetails");
      notificationDetails.innerHTML = "";

      if (data.length === 0) {
        notificationDetails.innerHTML = "<p>No notifications found.</p>";
        return;
      }

      data.forEach(notification => {
        const notifItem = document.createElement("div");
        notifItem.className = `notification-item ${notification.is_read ? '' : 'unread'}`;
        notifItem.innerHTML = `
          <h5>${notification.title}</h5>
          <p>${notification.content}</p>
          <span>${new Date(notification.created_at).toLocaleString()}</span>
        `;
        notificationDetails.appendChild(notifItem);
      });
    })
    .catch(error => console.error("Error fetching notifications:", error));
}

function markAllAsRead() {
  fetch("mark_as_read.php")
    .then(response => response.json())
    .then(data => {
      if (data.status === "success") {
        loadNotifications();
      }
    })
    .catch(error => console.error("Error marking notifications as read:", error));
}
