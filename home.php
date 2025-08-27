<?php
// Include any necessary PHP code or database logic here if required
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Voice Recorder UI</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/log.css">
  <style>

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(180deg, #25304d, #5e2b75, #2a2453);
      color: white;
      height: 100vh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: all 0.3s ease;
    }

    .top-bar {
      width: 90%;
      display: flex;
      justify-content: space-between;
      padding: 70px 20px;
      font-size: 30px;
    }

    .top-bar i {
      cursor: pointer;
    }

    .recording-text {
      margin-top: 5px;
      font-size: 18px;
      font-weight: normal;
      font-style: normal;
      text-decoration: none;
    }

    .wave {
      margin-top: 40px;
      width: 180px;
      height: 180px;
      border-radius: 50%;
      background: radial-gradient(circle at center, rgba(255,255,255,0.2), transparent);
      animation: pulse 2s infinite;
      position: relative;
    }

    .wave::after {
      content: "";
      position: absolute;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: rgba(163, 93, 245, 0.2);
      filter: blur(10px);
    }

    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      100% { transform: scale(1.1); opacity: 0.8; }
    }

    .bottom-bar {
      position: absolute;
      bottom: 40px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 40px;
    }

    .icon-btn, .record-btn {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      display: flex;
      justify-content: center;
      align-items: center;
      backdrop-filter: blur(8px);
      cursor: pointer;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }

    .record-btn {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #00f2fe, #7a08fa);
      position: relative;
    }

    .record-btn::before {
      content: "";
      position: absolute;
      width: 110%;
      height: 110%;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
      top: -5%;
      left: -5%;
      animation: record-pulse 1.5s infinite;
    }

    @keyframes record-pulse {
      0% { transform: scale(1); opacity: 1; }
      100% { transform: scale(1.3); opacity: 0; }
    }

 .settings-panel {
  position: fixed;
  top: 0;
  left: -300px;
  width: 280px;
  height: 100%;
  background: rgba(255, 255, 255, 0.15); /* More transparent white */
  backdrop-filter: blur(80px);
  padding: 20px;
  color: #ffffff; /* Attractive purple */
  box-shadow: 2px 0 20px rgba(0, 0, 0, 0.3);
  transition: all 0.4s ease-in-out;
  z-index: 1000;
  border-right: 1px solid rgba(255, 251, 251, 0.1);
  font-family: 'Segoe UI', sans-serif;
  animation: slideIn 0.5s ease forwards;
  opacity: 0;
}

.settings-panel.open {
  left: 0;
  opacity: 1;
}

@keyframes slideIn {
  0% { transform: translateX(-50px); opacity: 0; }
  100% { transform: translateX(0); opacity: 1; }
}

.settings-panel h3 {
  font-size: 22px;
  margin-bottom: 20px;
  color: #ffffff;
  font-weight: 600;
  letter-spacing: 0.5px;
}

.setting-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
  padding: 10px;
  border-radius: 10px;
  transition: all 0.3s ease;
  cursor: pointer;
  font-weight: 500;
}

.setting-item:hover {
  background-color: rgba(221, 255, 194, 0.25);
  transform: scale(1.05);
  color: #75fa08;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.setting-item label {
  font-size: 14px;
  transition: color 0.3s ease;
}

.switch {
  position: relative;
  display: inline-block;
  width: 45px;
  height: 25px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 34px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 19px;
  width: 19px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}

.switch input:checked + .slider {
  background-color: #1cfa08;
}

.switch input:checked + .slider:before {
  transform: translateX(20px);
}

select {
  padding: 4px 8px;
  border-radius: 6px;
  border: none;
  font-size: 14px;
  background: rgba(255, 255, 255, 0.5);
  color: #007579;
  font-weight: 500;
  transition: all 0.3s ease;
}

select:hover {
  background: rgba(255, 255, 255, 0.7);
  transform: scale(1.03);
}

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
.back-btn {
  position: absolute;
  top: 10px;
  left: 20px;
  background-color: #444;
  color:rgb(75, 174, 199);
  padding: 10px 10px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: bold;
  transition: background-color 0.3s;
  z-index: 1000;
}

.back-btn:hover {
  background-color: #333;
  color: #fff;
}


  </style>
</head>
<body>
 
<a href="Dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
  
  <div class="top-bar">
    <i class="fa-solid fa-bars" id="menuBtn"></i>
    <i class="fa-regular fa-bell" id="notifBtn" style="cursor: pointer;"></i>
 
</div>

<div class="notification-panel" id="notificationPanel">
  <div class="panel-header">
    <h3>Notifications</h3>
    <span class="close-btn" onclick="closePanel()">&times;</span>
  </div>
  <div class="panel-body" id="notificationDetails">
   
  </div>
  <div class="mark-all" onclick="markAllAsRead()">Mark all as read</div>
</div>

  <div class="recording-text" id="textContent">Start Recording</div>
  <div class="wave"></div>

  <div class="bottom-bar">
  <div class="icon-btn" id="messageBtn"><i class="fa-regular fa-comment-dots"></i></div>
  <div class="record-btn"><i class="fa-solid fa-microphone"></i></div>
  <div class="icon-btn" id="cancelBtn"><i class="fa-solid fa-xmark"></i></div>
</div>

  <div class="settings-panel" id="settingsPanel">
    <h3>Settings</h3>

    <div class="setting-item">
      <label>Bold</label>
      <label class="switch">
        <input type="checkbox" id="boldToggle">
        <span class="slider"></span>
      </label>
    </div>

    <div class="setting-item">
      <label>Italic</label>
      <label class="switch">
        <input type="checkbox" id="italicToggle">
        <span class="slider"></span>
      </label>
    </div>

    <div class="setting-item">
      <label>Underline</label>
      <label class="switch">
        <input type="checkbox" id="underlineToggle">
        <span class="slider"></span>
      </label>
    </div>

    <div class="setting-item">
        <label>Change Language</label>
        <select id="langSelect">
          <option value="ar">Arabic</option>
          <option value="en">English</option>
        </select>
    </div>
    
    <div class="setting-item">
      <label>Font Color</label>
      <select id="colorSelect">
        <option value="#000000">Black</option>
        <option value="#ff69b4">Pink</option>
        <option value="#00ffff">Cyan</option>
        <option value="#7a08fa">Purple</option>
      </select>
    </div>

    <div class="setting-item">
      <label>Font Family</label>
      <select id="fontSelect">
        <option value="'Segoe UI', sans-serif">Segoe UI</option>
        <option value="'Arial', sans-serif">Arial</option>
        <option value="'Courier New', monospace">Courier</option>
        <option value="'Georgia', serif">Georgia</option>
      </select>
    </div>

    <div class="setting-item">
      <label>Font Size</label>
      <select id="sizeSelect">
        <option value="14px">Small</option>
        <option value="18px" selected>Medium</option>
        <option value="22px">Large</option>
        <option value="26px">Extra Large</option>
      </select>
    </div>
  </div>

  <script>
    const settingsPanel = document.getElementById('settingsPanel');
    const menuBtn = document.getElementById('menuBtn');
    
    const textContent = document.getElementById('textContent');

    const colorSelect = document.getElementById('colorSelect');
    const fontSelect = document.getElementById('fontSelect');
    const sizeSelect = document.getElementById('sizeSelect');

    const langSelect = document.getElementById('langSelect');
    const boldToggle = document.getElementById('boldToggle');
    const italicToggle = document.getElementById('italicToggle');
    const underlineToggle = document.getElementById('underlineToggle');

    let recognition;
    let isRecording = false;

    const micButton = document.querySelector(".record-btn");

    menuBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      settingsPanel.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
      if (!settingsPanel.contains(e.target) && !menuBtn.contains(e.target)) {
        settingsPanel.classList.remove('open');
      }
    });

    colorSelect.addEventListener('change', () => {
      textContent.style.color = colorSelect.value;
    });

    fontSelect.addEventListener('change', () => {
      textContent.style.fontFamily = fontSelect.value;
    });

    sizeSelect.addEventListener('change', () => {
      textContent.style.fontSize = sizeSelect.value;
    });

    boldToggle.addEventListener('change', () => {
      textContent.style.fontWeight = boldToggle.checked ? 'bold' : 'normal';
    });

    italicToggle.addEventListener('change', () => {
      textContent.style.fontStyle = italicToggle.checked ? 'italic' : 'normal';
    });

    underlineToggle.addEventListener('change', () => {
      textContent.style.textDecoration = underlineToggle.checked ? 'underline' : 'none';
    });

    micButton.addEventListener("click", () => {
      if (!isRecording) {
        startRecording();
      } else {
        stopRecording();
      }
    });

    function startRecording() {
      if (!('webkitSpeechRecognition' in window)) {
        alert('Sorry, your browser does not support Speech Recognition.');
        return;
      }

      recognition = new webkitSpeechRecognition();
      recognition.lang = ''; // Leave language empty for automatic detection
      recognition.continuous = false;
      recognition.interimResults = false;

      recognition.onstart = function() {
        isRecording = true;
        textContent.innerText = "Listening...";
      };

      recognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript;
        localStorage.setItem('recordedText', transcript); // Store the text
        window.location.href = "recorded.php"; // Navigate to the second page
      };

      recognition.onerror = function(event) {
        alert("Error occurred: " + event.error);
        isRecording = false;
      };

      recognition.start();
    }

    function stopRecording() {
      if (recognition) {
        recognition.stop();
        isRecording = false;
      }
    }

    document.getElementById("messageBtn").addEventListener("click", function() {
    window.location.href = "signall.php";

    
  });



  </script>
<script>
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
const cancelBtn = document.getElementById("cancelBtn");

cancelBtn.addEventListener("click", () => {
  stopRecording(); 
  textContent.innerText = "Recording Cancelled"; 
  localStorage.removeItem("recordedText");
});
</script>


</body>
</html>
