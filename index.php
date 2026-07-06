<!DOCTYPE html>
<html>
<head>
  <title>Local Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: Arial; padding: 20px; background:#f2f2f2; }
    .box { background:white; padding:20px; border-radius:10px; max-width:400px; margin:auto; }
    input, textarea {
      width:100%;
      padding:10px;
      margin:10px 0;
      border-radius:5px;
      border:1px solid #ccc;
    }
    button {
      width:100%;
      padding:10px;
      background:green;
      color:white;
      border:none;
      border-radius:5px;
      font-size:16px;
    }
    a { display:block; margin-top:15px; text-align:center; }
  </style>
</head>
<body>

<div class="box">
  <h2>Submit Info</h2>

  <form action="submit.php" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <textarea name="message" placeholder="password" required></textarea>
    <button type="submit">Send</button>
  </form>

  <a href="view.php">📄 View Submissions</a>
</div>

</body>
</html>