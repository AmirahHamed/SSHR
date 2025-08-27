<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Suggestions - Smart Text Converter</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

    .suggestions-form {
      background: rgba(255, 255, 255, 0.05);
      padding: 20px 30px;
      border-radius: 12px;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    .suggestions-form input, .suggestions-form textarea, .suggestions-form button {
      width: 100%;
      margin-bottom: 15px;
      padding: 10px;
      border: none;
      border-radius: 8px;
      outline: none;
    }

    .suggestions-form button {
      background-color: #ffd369;
      color: #1d1e33;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .suggestions-form button:hover {
      background-color: #e6b347;
    }
  </style>
</head>
<body>
  <header>Suggestions - Smart Text Converter</header>

  <div class="suggestions-form">
    <input type="text" id="username" placeholder="Username" readonly value="User123">
    <input type="email" id="email" placeholder="Email" readonly value="user@example.com">
    <textarea id="suggestion" rows="5" placeholder="Write your suggestion here..."></textarea>
    <button onclick="submitSuggestion()">Submit Suggestion</button>
  </div>

  <script>
    function submitSuggestion() {
      const username = document.getElementById('username').value;
      const email = document.getElementById('email').value;
      const suggestion = document.getElementById('suggestion').value;

      if (!suggestion.trim()) {
        alert('Please write your suggestion.');
        return;
      }

      // Here we would send this data to the admin (for now, just console log)
      console.log('Suggestion submitted:', { username, email, suggestion });
      alert('Your suggestion has been submitted. Thank you!');
      document.getElementById('suggestion').value = '';
    }
  </script>
</body>
</html>
Suggestions