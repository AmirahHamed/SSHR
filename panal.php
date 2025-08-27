<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Notification Bell</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(180deg, #25304d, #5e2b75, #2a2453);
      color: white;
      height: 100vh;
      overflow: hidden;
    }

    .top-bar {
      width: 100%;
      display: flex;
      justify-content: flex-end;
      align-items: center;
      padding: 20px;
      font-size: 30px;
      box-sizing: border-box;
    }

    .top-bar i {
      cursor: pointer;
      padding: 10px;
      background-color: rgba(255,255,255,0.1);
      border-radius: 50%;
      transition: background 0.3s;
    }

    .top-bar i:hover {
      background-color: rgba(255,255,255,0.3);
    }

    /* Notification Panel */
    .notification-panel {
      position: fixed;
      top: 0;
      right: -400px;
      width: 350px;
      height: 100%;
      background-color: #fff;
      box-shadow: -2px 0 10px rgba(0,0,0,0.2);
      transition: right 0.4s ease;
      z-index: 9999;
      overflow-y: auto;
    }

    .notification-panel.active {
      right: 0;
    }

    .panel-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px;
      background: #007bff;
      color: white;
    }

    .panel-body {
      padding: 15px;
      color: #333;
    }

    .notification-item {
      border-bottom: 1px solid #ccc;
      margin-bottom: 10px;
      padding-bottom: 10px;
    }

    .notification-item span {
      font-size: 12px;
      color: #888;
    }
  </style>
</head>
<body>

  <!-- Top Bar with Bell Icon -->
  <div class="top-bar">
    <i class="fas fa-bell" id="notifBtn"></i>
  </div>

  <!-- Notification Panel -->
  <div class="notification-panel" id="notificationPanel">
    <div class="panel-header">
      <h4>Notifications</h4>
      <button onclick="closePanel()" style="background: none; border: none; color: white; font-size: 20px;">&times;</button>
    </div>
    <div class="panel-body">
      <div class="notification-item">
        <strong>New Alert!</strong>
        <br>
        <span>Today at 3:45 PM</span>
      </div>
      <div class="notification-item">
        <strong>Security Update</strong>
        <br>
        <span>Yesterday at 8:15 PM</span>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script>
    const notifBtn = document.getElementById("notifBtn");
    const notificationPanel = document.getElementById("notificationPanel");

    notifBtn.addEventListener("click", () => {
      notificationPanel.classList.toggle("active");
    });

    function closePanel() {
      notificationPanel.classList.remove("active");
    }

    // Close when clicking outside
    document.addEventListener("click", function(event) {
      const isClickInside = notificationPanel.contains(event.target) || notifBtn.contains(event.target);
      if (!isClickInside) {
        notificationPanel.classList.remove("active");
      }
    });
  </script>
</body>
</html>
