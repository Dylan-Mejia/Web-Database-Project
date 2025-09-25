<?php
// I certify that this submission is my own original work. – Dylan Mejia
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: userlogin.php");
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<body>
    <h3>Welcome to the Database Main Menu</h3>
    <h3>You are now logged in as '<?php echo $username; ?>'</h3> 
    <a href="listRecords.php"><button>List Records</button></a><br>
    <a href="addRecords.php"><button>Add Records</button></a><br>
    <a href="searchRecords.php"><button>Search for Records</button></a><br>
    <a href="deleteRecords.php"><button>Delete Records</button></a><br>
    <a href="logout.php"><button>Logout</button></a><br>
</body>
</html>

