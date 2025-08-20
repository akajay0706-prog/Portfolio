<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);
    
    $line = date("Y-m-d H:i:s") . " | Name: $name | Email: $email | Message: $message" . PHP_EOL;
    
    file_put_contents("contacts.txt", $line, FILE_APPEND | LOCK_EX);
    
    echo "<script>alert('Thanks! Your details are saved.'); window.location.href='index.html';</script>";
}
?>
