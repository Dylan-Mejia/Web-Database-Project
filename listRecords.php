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

$sql = "SELECT * FROM playerInfo";
$result = $conn->query($sql);

?>

<h3>Player Information</h3>
<table border="1">
    <tr>
        <th>Player ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>XP Level</th>
        <th>Hours Played</th>
        <th>Account Created</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['playerID']) . "</td>
                    <td>" . htmlspecialchars($row['playerUsername']) . "</td>
                    <td>" . htmlspecialchars($row['playerEmail']) . "</td>
                    <td>" . htmlspecialchars($row['playerXPLevel']) . "</td>
                    <td>" . htmlspecialchars($row['hoursPlayed']) . "</td>
                    <td>" . htmlspecialchars($row['accountCreated']) . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No records found</td></tr>";
    }
    $conn->close();
    ?>
</table>

<br>
<a href="mainMenu.php"><button>Back to Main Menu</button></a>