<!DOCTYPE html>
<html>
<head>
  <title>Submissions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: Arial; padding:20px; background:#f2f2f2; }
    .box { background:white; padding:20px; border-radius:10px; max-width:600px; margin:auto; }
    pre {
      background:#000;
      color:#0f0;
      padding:15px;
      border-radius:5px;
      overflow:auto;
    }
    a { display:block; margin-top:15px; }
  </style>
</head>
<body>

<div class, 77 6 ="box">
  <h2>📄 Submissions</h2>

  <pre>
<?php
if (file_exists("data.txt")) {
  echo htmlspecialchars(file_get_contents("data.txt"));
} else {
  echo "No submissions yet.";
}
?>
  </pre>

  <a href="index.php">⬅ Back</a>
</div>

</body>
</html>