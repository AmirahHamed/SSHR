<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saved Texts - Smart Text Converter</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #1d1e33, #0e0e1e);
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }

    header {
      font-size: 2rem;
      color: #ffd369;
      margin-bottom: 20px;
    }

    .saved-texts {
      max-width: 800px;
      width: 100%;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 12px;
      padding: 20px;
      overflow-y: auto;
      max-height: 400px;
    }

    .text-item {
      background: rgba(255, 255, 255, 0.1);
      margin-bottom: 15px;
      padding: 15px;
      border-radius: 8px;
      position: relative;
    }

    .text-item p {
      margin-bottom: 10px;
    }

    .text-item button {
      position: absolute;
      right: 10px;
      top: 10px;
      background: #e74c3c;
      border: none;
      color: #fff;
      padding: 5px 10px;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .text-item button:hover {
      background: #c0392b;
    }

    .add-text {
      margin-top: 20px;
      display: flex;
      gap: 10px;
    }

    .add-text textarea {
      width: 70%;
      padding: 10px;
      border-radius: 8px;
      border: none;
      outline: none;
    }

    .add-text button {
      padding: 10px 15px;
      background: #ffd369;
      color: #1d1e33;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .add-text button:hover {
      background: #e6b347;
    }

  </style>
  <script>
    async function downloadPDF(text) {
      const {{ jsPDF }} = await import('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
      const doc = new jsPDF();
      doc.text(text, 10, 10);
      doc.save('saved_text.pdf');
    }
  </script>
</head>
<body>
  <header>Saved Texts - Smart Text Converter</header>

  <div class="saved-texts">
    <div class="text-item">
      <p>This is a saved text example. You can edit, download, or delete it.</p>
      <button onclick="downloadPDF('This is a saved text example.')">Download PDF</button>
      <button>Delete</button>
    </div>
  </div>

  <div class="add-text">
    <textarea placeholder="Add new text..."></textarea>
    <button>Add Text</button>
  </div>

</body>
</html>