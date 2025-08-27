<?php
// Include any necessary PHP code or database logic here if required
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Home - Smart Text Converter</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(180deg, #25304d, #5e2b75, #2a2453);
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    header {
      width: 100%;
      padding: 20px 40px;
      background-color: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      text-align: center;
      font-size: 2rem;
      font-weight: bold;
      color:rgb(255, 255, 255);
      position: sticky;
      top: 0;
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logout-button {
      font-size: 1rem;
      background-color: #e74c3c;
      color: #fff;
      padding: 8px 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .logout-button:hover {
      background-color: #c0392b;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      justify-content: center;
      padding: 60px 20px 40px;
    }

    .card {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      width: 300px;
      text-align: center;
      padding: 30px 20px;
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
    }

    .card i {
      font-size: 3rem;
      color:rgb(255, 255, 255);
      margin-bottom: 10px;
    }

    .card p {
      font-size: 0.95rem;
      color: #ccc;
    }

    .card a {
      display: inline-block;
      margin-top: 15px;
      padding: 8px 16px;
      background-color:rgb(255, 254, 251);
      color: #1d1e33;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s;
    }

    .card a:hover {
      background-color:rgb(255, 255, 255);
    }

    .info-section {
      background-color: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(6px);
      padding: 40px 20px;
      margin-top: 40px;
      text-align: center;
      max-width: 800px;
      border-radius: 12px;
      color: #ccc;
    }

    .info-section h2 {
      font-size: 1.8rem;
      margin-bottom: 15px;
      color:rgb(255, 255, 255);
    }

    .info-section p {
      font-size: 1rem;
      line-height: 1.6;
    }

    .info-section img {
      width: 100%;
      max-width: 600px;
      border-radius: 12px;
      margin-bottom: 20px;
    }

  </style>
</head>
<body>
  <header>
    Smart Text Converter
    <a href="logout.php"><button class="logout-button">Logout</button></a>
    
  </header>

  <div class="container">
    <div class="card">
      <i class="fas fa-microphone-alt"></i>
      <h3>Convert Speech to Text</h3>
      <p>Transform spoken language into clear written text with ease.</p>
      <a href="home.php">Start</a>
    </div>

    <div class="card">
      <i class="fas fa-pen-nib"></i>
      <h3>Convert Handwriting</h3>
      <p>Draw using mouse or touch, and convert to editable digital text.</p>
      <a href="signall.php">Start</a>
    </div>

    <div class="card">
      <i class="fas fa-file-lines"></i>
      <h3>Manage Text Files</h3>
      <p>View, save, or export your previously converted texts.</p>
      <a href="manage_texts.php">Start</a>
    </div>
  </div>

  <div class="info-section">
    <img src="12.png" alt="About Image">
    <h2>About Smart Text Converter</h2>
    <p>Smart Text Converter is an advanced platform that allows users to convert speech, handwriting, and manage text files easily and efficiently. Our user-friendly design ensures a seamless experience for everyone.</p>
  </div>
</body>
</html>
