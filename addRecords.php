<?php
// I certify that this submission is my own original work. – Dylan Mejia
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: userlogin.php");
    exit;
}

$host = 'localhost';
$username = 'userfa24';
$password = 'pwdfa24';
$database = 'bcs350fa24';

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $playerID = htmlspecialchars($_POST['playerID']);
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $xpLevel = (int)$_POST['xpLevel'];
    $hoursPlayed = (int)$_POST['hoursPlayed'];
    $accountCreated = (int)$_POST['accountCreated'];

    $stmt = $conn->prepare('INSERT INTO playerInfo (playerID, playerUsername, playerEmail, playerXPLevel, hoursPlayed, accountCreated) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssiis', $playerID, $username, $email, $xpLevel, $hoursPlayed, $accountCreated);

    if ($stmt->execute()) {
        echo "New record has been added!<br>";
    } else {
        echo "Failed to add record.<br>";
    }
    $stmt->close();
    $conn->close();
}
?>

<h3>Add a New Record</h3>
<form method="post">
    Player ID: <input type="text" name="playerID" required><br>
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    XP Level: <input type="number" name="xpLevel" required><br>
    Hours Played: <input type="number" name="hoursPlayed" required><br>
    Account Created (Year): <input type="number" name="accountCreated" required><br>
    <input type="submit" value="Add New Record">
</form>
<br>
<a href="mainMenu.php"><button>Back to Main Menu</button></a>