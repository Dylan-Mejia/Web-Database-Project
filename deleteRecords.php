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
    $id = htmlspecialchars($_POST['id']);
    
    $stmt = $conn->prepare('DELETE FROM playerInfo WHERE playerID = ?');
    $stmt->bind_param('s', $id);

    if ($stmt->execute()) {
        echo "Record deleted successfully!<br>";
    } else {
        echo "Failed to delete record.<br>";
    }

    $stmt->close();
    $conn->close();
}
?>

<h3>Delete Record</h3>
<form method="post">
    Enter a Player ID to delete the record: <input type="text" name="id" required><br>
    <input type="submit" value="Delete Record">
</form>
<br>
<a href="mainMenu.php"><button>Back to Main Menu</button></a>
