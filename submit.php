<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = htmlspecialchars($_POST['name']);
  $message = htmlspecialchars($_POST['message']);
  $date = date("Y-m-d H:i:s");

  if (!empty($name) && !empty($message)) {

    $data = "[$date] Name: $name | Message: $message\n";

    file_put_contents("data.txt", $data, FILE_APPEND);

    echo "<h2>✅ Submitted successfully!</h2>";
    echo "<a href='index.php'>⬅ Go back</a>";

  } else {
    echo "❌ Please fill all fields.";
  }

} else {
  echo "Invalid request.";
}
?>