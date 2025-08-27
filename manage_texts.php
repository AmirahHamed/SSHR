<?php
$directory = "texts/";

if (!is_dir($directory)) {
    mkdir($directory, 0777, true);
}

if (isset($_GET['delete'])) {
    $file = basename($_GET['delete']);
    unlink($directory . $file);
    header("Location: manage_texts.php");
    exit;
}

$content = '';
$fileTitle = '';
if (isset($_GET['view'])) {
    $file = basename($_GET['view']);
    $path = $directory . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        $fileTitle = $file;
    }
}

$files = array_filter(scandir($directory), function($f) use ($directory) {
    return is_file($directory . $f) && pathinfo($f, PATHINFO_EXTENSION) === 'txt';
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Text Files</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(145deg, #1f1f2e, #2c2c4d);
      color: #fff;
      margin: 0;
      padding: 50px 20px;
      text-align: center;
    }

    h1 {
      font-size: 2.2rem;
      color: #ffd369;
      margin-bottom: 40px;
    }

    table {
      width: 90%;
      margin: 0 auto;
      border-collapse: collapse;
      background: rgba(255, 255, 255, 0.04);
      border-radius: 16px;
      overflow: hidden;
      backdrop-filter: blur(6px);
    }

    th, td {
      padding: 16px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    th {
      background-color: rgba(255, 255, 255, 0.07);
      color: #ffd369;
    }

    td a {
      padding: 6px 12px;
      margin: 2px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      font-size: 0.9rem;
      transition: 0.3s;
    }

    .btn-view {
      background-color: #3498db;
      color: #fff;
    }

    .btn-download {
      background-color: #2ecc71;
      color: #fff;
    }

    .btn-delete {
      background-color: #e74c3c;
      color: #fff;
    }

    td a:hover {
      opacity: 0.85;
    }

    .content-box {
      margin-top: 50px;
      background: rgba(255,255,255,0.05);
      padding: 30px;
      border-radius: 16px;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
      text-align: left;
      box-shadow: 0 0 25px rgba(0,0,0,0.5);
    }

    .content-box h2 {
      margin-bottom: 20px;
      color: #ffd369;
    }

    pre {
      white-space: pre-wrap;
      line-height: 1.6;
      font-size: 0.95rem;
      color: #f1f1f1;
    }

    .back-link {
      display: inline-block;
      margin-top: 20px;
      color: #ccc;
      text-decoration: none;
    }

    .back-link:hover {
      color: #ffd369;
    }
    .back-btn {
  position: absolute;
  top: 20px;
  left: 20px;
  background-color: #444;
  color: #ffd369;
  padding: 10px 18px;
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
    
<a href="home.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>

  <h1><i class="fas fa-file-alt"></i> Manage Text Files</h1>

  <?php if (!$content): ?>
    <?php if (empty($files)): ?>
      <p>No files found.</p>
    <?php else: ?>
      <table>
        <tr>
          <th>File Name</th>
          <th>Actions</th>
        </tr>
        <?php foreach ($files as $file): ?>
          <tr>
            <td><?= htmlspecialchars($file) ?></td>
            <td>
              <a class="btn-view" href="?view=<?= urlencode($file) ?>"><i class="fas fa-eye"></i> View</a>
              <a class="btn-download" href="<?= $directory . urlencode($file) ?>" download><i class="fas fa-download"></i> Download</a>
              <a class="btn-delete" href="?delete=<?= urlencode($file) ?>" onclick="return confirm('Are you sure you want to delete this file?');"><i class="fas fa-trash"></i> Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  <?php else: ?>
    <div class="content-box">
      <h2><i class="fas fa-file-lines"></i> <?= htmlspecialchars($fileTitle) ?></h2>
      <pre><?= htmlspecialchars($content) ?></pre>
      <a href="manage_texts.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Files</a>
    </div>
  <?php endif; ?>

</body>
</html>
