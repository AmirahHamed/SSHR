<?php
$saveMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST["text"] ?? '';
    $filename = trim($_POST["filename"] ?? '');

    if (!empty($text) && !empty($filename)) {
        // تأكد من أن اسم الملف لا يحتوي على رموز خطيرة
        $safeFilename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $filename) . ".txt";
        $filePath = "texts/" . $safeFilename;

        // حفظ النص داخل الملف
        file_put_contents($filePath, $text);
        $saveMessage = "✅ Text saved as '$safeFilename'.";
    } else {
        $saveMessage = "⚠️ Please enter both filename and text.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Save Text</title>
  <style>
    body {
      background-color: #2a2453;
      color: #fff;
      font-family: Arial, sans-serif;
      padding: 50px;
      text-align: center;
    }

    h1 {
      color: #ffd369;
      margin-bottom: 20px;
    }

    form {
      background: rgba(255, 255, 255, 0.05);
      padding: 20px;
      border-radius: 12px;
      max-width: 600px;
      margin: 0 auto;
    }

    textarea, input[type="text"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 8px;
      border: none;
      resize: vertical;
    }

    button {
      padding: 10px 20px;
      background-color: #ffd369;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background-color: #e6b347;
    }

    .message {
      margin-top: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h1>Save a New Text File</h1>

<form method="post" action="">
  <input type="text" name="filename" placeholder="Enter filename" required />
  <textarea name="text" rows="10" placeholder="Enter your text here..." required></textarea>
  <button type="submit">Save</button>
</form>

<?php if ($saveMessage): ?>
  <p class="message"><?= htmlspecialchars($saveMessage) ?></p>
<?php endif; ?>

</body>
</html>
