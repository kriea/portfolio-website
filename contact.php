<?php include 'includes/header.php'; ?>
<h1>Contact Me</h1>
<form action="contact.php" method="post">
    <label>Name:</label><input type="text" name="name"><br>
    <label>Email:</label><input type="email" name="email"><br>
    <label>Message:</label><textarea name="message"></textarea><br>
    <input type="submit" value="Send">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    echo "<p>Thanks, $name! Your message has been received.</p>";
    // Optional: Save to database or send email with PHPMailer
}
?>
<?php include 'includes/footer.php'; ?>
