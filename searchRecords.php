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

$searchFields = ['playerUsername', 'playerEmail', 'playerID'];

$results = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = $_POST['field'];
    $value = htmlspecialchars($_POST['value']);


    if (in_array($field, $searchFields)) {
        $stmt = $conn->prepare("SELECT * FROM playerInfo WHERE $field LIKE ?");
        $searchValue = "%$value%";
        $stmt->bind_param('s', $searchValue);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $results[] = $row;
            }
        } else {
            echo "Search error.<br>";
        }

        $stmt->close();
    } else {
        echo "Invalid search field.<br>";
    }
}

$conn->close();
?>

<h3>Search for a Record</h3>
<form method="post">
    Search by:
    <select name="field">
        <option value="playerUsername">Username</option>
        <option value="playerEmail">Email</option>
        <option value="playerID">Player ID</option>
    </select>
    <br>
    Field Value: <input type="text" name="value" required><br>
    <input type="submit" value="Search">
</form>
<br>

<?php if (!empty($results)): ?>
    <table border="1">
        <tr>
            <th>Player ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>XP Level</th>
            <th>Hours Played</th>
            <th>Account Created</th>
        </tr>
        <?php foreach ($results as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['playerID']) ?></td>
                <td><?= htmlspecialchars($row['playerUsername']) ?></td>
                <td><?= htmlspecialchars($row['playerEmail']) ?></td>
                <td><?= htmlspecialchars($row['playerXPLevel']) ?></td>
                <td><?= htmlspecialchars($row['hoursPlayed']) ?></td>
                <td><?= htmlspecialchars($row['accountCreated']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): 
?>
<p>No records found.</p>
<?php endif; 
?>

<br>
<a href="mainMenu.php"><button>Back to Main Menu</button></a>