<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $msg = trim($_POST["message"]);

    if (empty($name) || empty($email) || empty($msg)) {
        $message = "All fields are required.";
    } else {
        $message = "Thank you, $name! Your message has been received.";
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Form</title>
</head>
<body>
    <h2>Contact Us</h2>

    <p><?php echo $message; ?></p>

    <form method="post">
        <input type="text" name="name" placeholder="Your Name" required><br><br>
        <input type="email" name="email" placeholder="Your Email" required><br><br>
        <textarea name="message" placeholder="Your Message" required></textarea><br><br>
        <button type="submit">Send Message</button>
    </form>
</body>
</html>