<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notification System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .top-bar {
      display: flex;
      justify-content: space-between;
      padding: 10px 20px;
      background-color: #007bff;
      color: #fff;
    }

    .notification-panel {
  position: fixed;
  top: 0;
  right: -350px;
  width: 350px;
  height: 100%;
  background: rgba(0, 0, 0, 0.9);
  color: white;
  transition: right 0.4s ease;
  z-index: 1000;
  overflow-y: auto;
}

.notification-panel.active {
  right: 0;
}

.notification-panel .panel-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px;
  background: #007bff;
  color: white;
}

.notification-item {
  padding: 10px;
  border-bottom: 1px solid #ddd;
}

.notification-item.unread {
  background-color: #f1f8ff;
}

.mark-all {
  padding: 10px;
  text-align: right;
  cursor: pointer;
  color: #007bff;
}

  </style>
</head>
<body>

<div class="top-bar">

  <i class="fa-regular fa-bell" id="notifBtn" style="cursor: pointer;"></i>
</div>

<!-- نافذة الإشعارات المنبثقة -->
<div class="notification-modal" id="notificationModal">
  <div class="modal-content">
    <div class="modal-header">
      <h4>Notifications</h4>
      <span class="close-btn" onclick="closeNotificationModal()">&times;</span>
    </div>
    <div class="modal-body" id="notificationDetails"></div>
    <div class="mark-all" onclick="markAllAsRead()">Mark All as Read</div>
  </div>
</div>

<script>
document.getElementById("notifBtn").addEventListener("click", function() {
    loadNotifications();
    document.getElementById("notificationModal").style.display = "flex";
});

// إغلاق النافذة المنبثقة
function closeNotificationModal() {
    document.getElementById("notificationModal").style.display = "none";
}

// تحميل الإشعارات عبر AJAX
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

// تحديث حالة جميع الإشعارات كمقروءة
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
</script>

</body>
</html>
