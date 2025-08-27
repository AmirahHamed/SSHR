<?php
// Include any necessary PHP code or database logic here if required
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Speech to Text Translator</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: linear-gradient(180deg, #4e3b9b, #0f2027);
      color: white;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
      overflow: hidden;
    }

    .top-bar {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 20px;
      margin-bottom: 10px;
      position: relative;
    }

    .top-bar i {
      cursor: pointer;
      padding: 10px;
      transition: transform 0.3s ease;
    }

    .top-bar i:hover {
      transform: scale(1.2);
    }

    .dropdown {
      position: absolute;
      top: 40px; /* appears above the icon */
      left: 10px;
      background: rgba(0,0,0,0.7);
      border-radius: 10px;
      padding: 10px;
      display: none;
      flex-direction: column;
      gap: 5px;
      z-index: 10;
      max-height: 200px;
      overflow-y: auto;
      animation: fadeIn 0.3s ease-in-out;
    }

    .dropdown button {
      background: transparent;
      color: white;
      border: none;
      text-align: left;
      cursor: pointer;
      font-size: 14px;
    }

    .dropdown button:hover {
      text-decoration: underline;
    }

    .transcription-box {
      flex: 1;
      width: 90%;
      max-width: 400px;
      padding: 20px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      gap: 10px;
      overflow-y: auto;
      text-align: center;
      line-height: 1.8;
      user-select: text;
      transition: all 0.3s ease-in-out;
      animation: fadeIn 0.6s ease;
    }

    .arrow-down {
      font-size: 24px;
      margin: 10px 0;
      animation: bounce 1.2s infinite;
    }

    .bottom-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      max-width: 400px;
      padding: 0 40px;
      margin-top: 30px;
    }

    .btn-icon {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-size: 18px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .btn-icon:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    .mic-btn {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, #00f2fe, #7a08fa);
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 28px;
      color: white;
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .mic-btn:hover {
      transform: scale(1.1);
    }

    .action-buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 15px;
    }

    .action-buttons button {
      padding: 8px 16px;
      border: none;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.2);
      color: white;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .action-buttons button:hover {
      background: rgba(255, 255, 255, 0.4);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(5px); }
    }
    .sign-lang-btn {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, #00f2fe, #7a08fa);
  border-radius: 50%;
  display: flex;
  justify-content: center;
  
  font-size: 30px;
  color: white;
  box-shadow: 0 0 25px rgba(0,0,0,0.4);
  cursor: pointer;
  position: fixed;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 999;
  transition: transform 0.3s ease;
}

.sign-lang-btn:hover {
  transform: translateX(-50%) scale(1.1);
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

    .icon-btn i, .record-btn i {
      font-size: 22px;
      color: white;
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
    #noiseButton {
            background-color: #ff9800;
            color: white;
            font-size: 16px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: inline-block;
            margin-top: 20px;
        }

        #noiseIcon {
            margin-left: 10px;
        }
  </style>
</head>
<body>

  <div class="top-bar">
    <i class="fa-solid fa-language" onclick="toggleDropdown()" title="Translate"></i><!-- Button for Noise Suppression -->
<!-- Noise Suppression Icon -->
<button id="noiseButton" onclick="toggleNoiseSuppression()"><i id="noiseIcon" class="fas fa-microphone-slash"></i></button>
    <i class="fa-regular fa-floppy-disk" onclick="saveText()" title="Save Text"></i>

    <div class="dropdown" id="langDropdown">
      <button onclick="translateText('ar')">Arabic</button>
      <button onclick="translateText('en')">English</button>
      <button onclick="translateText('fr')">French</button>
      <button onclick="translateText('es')">Spanish</button>
      <button onclick="translateText('de')">German</button>
      <button onclick="translateText('it')">Italian</button>
      <button onclick="translateText('ru')">Russian</button>
      <button onclick="translateText('zh')">Chinese</button>
      <button onclick="translateText('ja')">Japanese</button>
      <button onclick="translateText('tr')">Turkish</button>
      <button onclick="translateText('ur')">Urdu</button>
      <button onclick="translateText('fa')">Persian</button>
      <button onclick="translateText('hi')">Hindi</button>
      <button onclick="translateText('pt')">Portuguese</button>
      <button onclick="translateText('ko')">Korean</button>
      <button onclick="translateText('th')">Thai</button>
      <button onclick="translateText('nl')">Dutch</button>
      <button onclick="translateText('id')">Indonesian</button>
      <button onclick="translateText('sv')">Swedish</button>
      <button onclick="translateText('pl')">Polish</button>
    </div>
  </div>

  <div class="transcription-box" id="textArea">
    Click the microphone button to start speaking...
    <div class="arrow-down"><i class="fa-solid fa-arrow-down"></i></div>
  </div>

  <div class="action-buttons">
    <button onclick="copyText()">Copy Text</button>
  </div>

  <div class="bottom-bar">
    <div class="btn-icon"><a href="home.php"><i class="fa-solid fa-arrow-left"></i></a></div>
    <div class="mic-btn" onclick="startRecording()"><i class="fa-solid fa-microphone"></i></div>
    <div class="btn-icon" id="signLangBtn"><a href="signall.php"><i class="fa-solid fa-hand"></i></a></div>
  </div>

  <script>
const textArea = document.getElementById('textArea');
        const langDropdown = document.getElementById('langDropdown');
        let recognition;
        let currentLang = 'en';

        function toggleDropdown() {
            langDropdown.style.display = langDropdown.style.display === 'flex' ? 'none' : 'flex';
        }

        function translateText(langCode) {
            currentLang = langCode;

            const translations = {
                en: "Click the microphone button to start speaking...",
                fr: "Cliquez sur le micro pour commencer à parler...",
                es: "Haz clic en el micrófono para empezar a hablar...",
                de: "Klicken Sie auf das Mikrofon, um zu sprechen...",
                it: "Clicca sul microfono per iniziare a parlare...",
                ru: "Нажмите на микрофон, чтобы начать говорить...",
                zh: "点击麦克风开始说话...",
                ja: "マイクをクリックして話し始めてください...",
                tr: "Konuşmaya başlamak için mikrofona tıklayın...",
                ur: "بولنا شروع کرنے کے لیے مائیک پر کلک کریں...",
                fa: "برای شروع صحبت روی میکروفون کلیک کنید...",
                hi: "बोलना शुरू करने के लिए माइक्रोफ़ोन पर क्लिक करें...",
                pt: "Clique no microfone para começar a falar...",
                ar: "اضغط على زر الميكروفون لبدء التحدث...",
                ko: "말하려면 마이크를 클릭하세요...",
                th: "คลิกที่ไมโครโฟนเพื่อเริ่มพูด...",
                nl: "Klik op de microfoon om te beginnen met spreken...",
                id: "Klik mikrofon untuk mulai berbicara...",
                sv: "Klicka på mikrofonen för att börja tala...",
                pl: "Kliknij mikrofon, aby rozpocząć mówienie..."
            };

            textArea.innerText = translations[langCode] || translations['en'];
            langDropdown.style.display = 'none';
        }

        function startRecording() {
            if (!('webkitSpeechRecognition' in window)) {
                alert('Sorry, your browser does not support Speech Recognition.');
                return;
            }

            recognition = new webkitSpeechRecognition();
            recognition.lang = currentLang;
            recognition.continuous = false;
            recognition.interimResults = false;

            recognition.onstart = function () {
                textArea.innerText = "Listening...";
            };

            recognition.onresult = function (event) {
                const transcript = event.results[0][0].transcript;
                textArea.innerText = transcript;
            };

            recognition.onerror = function (event) {
                textArea.innerText = "Error occurred: " + event.error;
            };

            recognition.start();
        }

        function copyText() {
            const tempInput = document.createElement('textarea');
            tempInput.value = textArea.innerText;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            alert('Text copied to clipboard!');
        }

        function saveText() {
            const text = textArea.innerText;
            const blob = new Blob([text], { type: 'text/plain' });
            const link = document.createElement('a');
            link.download = 'transcription.txt';
            link.href = window.URL.createObjectURL(blob);
            link.click();
        }

        let isNoiseSuppressed = false; // Noise suppression state
        let mediaRecorder;
        let audioStream;

        // Toggle noise suppression on icon click
        function toggleNoiseSuppression() {
            isNoiseSuppressed = !isNoiseSuppressed;
            const icon = document.getElementById('noiseIcon');

            // Change icon based on noise suppression state
            if (isNoiseSuppressed) {
                icon.classList.remove('fa-microphone-slash');
                icon.classList.add('fa-microphone');
            } else {
                icon.classList.remove('fa-microphone');
                icon.classList.add('fa-microphone-slash');
            }

            // If recording is in progress, stop it and restart with the new setting
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                stopRecording();
                // Wait a moment to ensure the previous recording is stopped before restarting
                setTimeout(startRecording, 500);
            }
        }

        function startRecordingWithNoiseSuppression() {
            navigator.mediaDevices.getUserMedia({
                audio: {
                    noiseSuppression: isNoiseSuppressed, // Apply noise suppression based on the state
                }
            })
            .then(stream => {
                audioStream = stream;
                mediaRecorder = new MediaRecorder(stream);

                // Handle recorded data
                mediaRecorder.ondataavailable = function(e) {
                    const audioBlob = e.data;
                    const audioURL = URL.createObjectURL(audioBlob);
                    // You can process or play the audio here
                    console.log("Audio recorded with noise suppression: " + isNoiseSuppressed);
                };

                mediaRecorder.start();
                console.log('Recording started');
            })
            .catch(error => {
                console.error('Error accessing microphone: ', error);
            });
        }

        function stopRecording() {
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                mediaRecorder.stop();
                audioStream.getTracks().forEach(track => track.stop()); // Stop all tracks
                console.log('Recording stopped');
            }
        }
  

</script>
<script>
// بعد تحميل الصفحة
window.onload = function() {
  const recordedText = localStorage.getItem('recordedText');
  if (recordedText) {
    document.getElementById('textArea').innerText = recordedText;
  }
};
</script>

</body>
</html>
