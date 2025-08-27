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


  </style>
</head>
<body>

<div class="top-bar">
  <i class="fa-solid fa-language" onclick="toggleDropdown()" title="Translate"></i>
  <i class="fa-regular fa-floppy-disk" onclick="saveText()" title="Save Text"></i>

  <div class="dropdown" id="langDropdown">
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
    <button onclick="translateText('ar')">Arabic</button>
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
</div>

<canvas id="canvas" width="0" height="0"></canvas>

<div class="action-buttons">
  <button onclick="copyText()">Copy Text</button>
</div>

<div class="bottom-bar">
  <div class="btn-icon"><a href="home.php"><i class="fa-solid fa-arrow-left"></i></a></div>
  <div class="mic-btn" onclick="toggleInputMode()"><i class="fa-solid fa-hand"></i></div>
  <div class="btn-icon" id="signLangBtn"><a href="recorded.php"><i class="fa-solid fa-microphone"></i></a></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tesseract.js@2.1.5/dist/tesseract.min.js"></script>
<script>
  const textArea = document.getElementById('textArea');
  const langDropdown = document.getElementById('langDropdown');
  const canvas = document.getElementById('canvas');
  const ctx = canvas.getContext('2d');

  let isDrawing = false;
  let drawingEnabled = false;

  function toggleDropdown() {
    langDropdown.style.display = langDropdown.style.display === 'flex' ? 'none' : 'flex';
  }

  function translateText(langCode) {
    let translations = {
      'en': 'Click the microphone button to start speaking...',
      'fr': 'Cliquez sur le micro pour commencer à parler...',
      'es': 'Haz clic en el micrófono para empezar a hablar...',
      'de': 'Klicken Sie auf das Mikrofon, um zu sprechen...',
      'it': 'Clicca sul microfono per iniziare a parlare...',
      'ru': 'Нажмите на микрофон, чтобы начать говорить...',
      'zh': '点击麦克风开始说话...',
      'ja': 'マイクをクリックして話し始めてください...',
      'tr': 'Konuşmaya başlamak için mikrofona tıklayın...',
      'ur': 'بولنا شروع کرنے کے لیے مائیک پر کلک کریں...',
      'fa': 'برای شروع صحبت روی میکروفون کلیک کنید...',
      'hi': 'बोलना शुरू करने के लिए माइक्रोफ़ोन पर क्लिक करें...',
      'pt': 'Clique no microfone para começar a falar...',
      'ar': 'اضغط على زر الميكروفون لبدء التحدث...',
      'ko': '말하려면 마이크를 클릭하세요...',
      'th': 'คลิกที่ไมโครโฟนเพื่อเริ่มพูด...',
      'nl': 'Klik op de microfoon om te beginnen met spreken...',
      'id': 'Klik mikrofon untuk mulai berbicara...',
      'sv': 'Klicka på mikrofonen för att börja tala...',
      'pl': 'Kliknij mikrofon, aby zacząć mówić...'
    };

    textArea.innerText = translations[langCode] || textArea.innerText;
    langDropdown.style.display = 'none';
  }

  function copyText() {
    navigator.clipboard.writeText(textArea.innerText).then(() => {
      alert("Text copied!");
    });
  }

  function saveText() {
    const text = textArea.innerText;
    const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'translated_text.txt';
    link.click();
  }

  let inputMode = 'drawing'; // modes: 'drawing', 'keyboard', 'speech'
let speechRecognition;
let recognitionActive = false;

function toggleInputMode() {
  if (inputMode === 'drawing') {
    inputMode = 'keyboard';
    canvas.style.display = 'none';
    textArea.innerText = ""; // 🔥 This line clears the text
    textArea.setAttribute("contenteditable", true);
    textArea.focus();
    alert("🖋️ Current mode: Typing with keyboard");

  } else if (inputMode === 'keyboard') {
    inputMode = 'speech';
    textArea.blur();
    startSpeechRecognition();
    alert("🎤 Current mode: Typing with voice");

  } else {
    inputMode = 'drawing';
    stopSpeechRecognition();
    textArea.setAttribute("contenteditable", false);
    textArea.blur();
    alert("🚫 Writing and recording stopped");
  }
}


textArea.setAttribute("contenteditable", true);

textArea.addEventListener("click", () => {
  if (inputMode === 'keyboard') {
    textArea.focus();
  }
});

function enableDrawing() {
  canvas.width = textArea.clientWidth;
  canvas.height = textArea.clientHeight;
  canvas.style.left = textArea.offsetLeft + "px";
  canvas.style.top = textArea.offsetTop + "px";
  canvas.style.display = "block";
  ctx.strokeStyle = "black";
  ctx.lineWidth = 2;
  ctx.lineCap = "round";
}

// Speech recognition logic
function startSpeechRecognition() {
  if (!('webkitSpeechRecognition' in window)) {
    alert("🎤 Speech Recognition غير مدعوم في هذا المتصفح.");
    return;
  }
  speechRecognition = new webkitSpeechRecognition();
  speechRecognition.lang = 'ar-SA';
  speechRecognition.continuous = true;
  speechRecognition.interimResults = true;

  speechRecognition.onresult = function(event) {
    let transcript = '';
    for (let i = event.resultIndex; i < event.results.length; ++i) {
      transcript += event.results[i][0].transcript;
    }
    textArea.innerText = transcript;
  };

  speechRecognition.onerror = function(event) {
    console.error("Speech error:", event.error);
  };

  speechRecognition.onend = function() {
    recognitionActive = false;
  };

  speechRecognition.start();
  recognitionActive = true;
}

function stopSpeechRecognition() {
  if (speechRecognition && recognitionActive) {
    speechRecognition.stop();
    recognitionActive = false;
  }
}


  function recognizeTextFromCanvas() {
    textArea.innerText = "🔍 Identifying the text...";
    Tesseract.recognize(
      canvas,
      'eng+ara+fr+es+de+it+ru+zh+ja+tr+ur+fa+hi+pt+ar+ko+th+nl+id+sv+pl',
      {
        logger: m => console.log(m)
      }
    ).then(({ data: { text } }) => {
      textArea.innerHTML = `<p style="margin: 0; padding: 10px;">${text || "❌ No text was recognized."}</p>`;
      canvas.style.display = 'none';
      canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
    });
  }
  const defaultMessage = "Click the microphone button to start speaking...";

textArea.addEventListener("click", function () {
  if (textArea.innerText.trim().includes(defaultMessage)) {
    textArea.innerText = ""; // مسح العبارة الافتراضية فقط
  }
});

</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
  const canvas = document.getElementById("drawCanvas");
  const ctx = canvas.getContext("2d");
  let drawing = false;

  canvas.addEventListener("mousedown", () => drawing = true);
  canvas.addEventListener("mouseup", () => drawing = false);
  canvas.addEventListener("mouseout", () => drawing = false);

  canvas.addEventListener("mousemove", draw);

  function draw(e) {
    if (!drawing) return;
    ctx.lineWidth = 2;
    ctx.lineCap = "round";
    ctx.strokeStyle = "#000";
    ctx.lineTo(e.offsetX, e.offsetY);
    ctx.stroke();
    ctx.beginPath();
    ctx.moveTo(e.offsetX, e.offsetY);
  }

  function clearCanvas() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  }

  function convertToText() {
   
    document.getElementById("convertedText").innerText = "✅ The handwritten text has been converted to text (example))";
  }

  function saveAsPDF() {
    const element = document.getElementById("mainContainer");
    const opt = {
      margin:       0.5,
      filename:     'handwriting-output.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2 },
      jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().from(element).set(opt).save();
  }
  const defaultMessage = "Click the microphone button to start speaking...";



</script>

</body>
</html>