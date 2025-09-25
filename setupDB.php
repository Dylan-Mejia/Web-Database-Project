<?php
// I certify that this submission is my own original work. – Dylan Mejia
$host = 'localhost';
$username = 'userfa24';
$password = 'pwdfa24';
$database = 'bcs350fa24'; 

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection Error: " . $conn->connect_error);
}

$conn->query("DROP TABLE IF EXISTS playerInfo");
$conn->query("DROP TABLE IF EXISTS users");

$createPlayerInfoTable = "
    CREATE TABLE IF NOT EXISTS playerInfo (
        playerID VARCHAR(10) PRIMARY KEY,
        playerUsername VARCHAR(100) NOT NULL,
	playerEmail VARCHAR (100) NOT NULL,
        playerXPLevel INT NOT NULL,
        hoursPlayed INT NOT NULL,
        accountCreated INT NOT NULL
    )
";
if ($conn->query($createPlayerInfoTable) === TRUE) {
    echo "Table 'playerInfo' created successfully<br>";
} else {
    die("Error creating 'playerInfo' table: " . $conn->error);
}

$insertPlayerData = "
    INSERT INTO playerInfo (playerID, playerUsername, playerEmail, playerXPLevel, hoursPlayed, accountCreated ) VALUES
    ('364782', 'DarkKnight76', 'plahm@yahoo.com', 263, 1671, 2021),
    ('132347', 'KingOfChaos55', 'thenry@gmail.com', 286, 1853, 2018),
    ('675210', 'DelicateFlower24', 'bmoore@aol.com', 225, 1155, 2023),
    ('591354', 'FuzzyBumpkin10', 'jkluivert@gmail.com', 234, 1432, 2020),
    ('103451', 'WaterBucket49', 'pschmeichel@hotmail.com', 297, 1934, 2018)
";
if ($conn->query($insertPlayerData) === TRUE) {
    echo "Table 'playerInfo' populated with initial data successfully<br>";
} else {
    die("Error inserting data: " . $conn->error);
}

$createUsersTable = "
    CREATE TABLE IF NOT EXISTS users (
        username VARCHAR(100) PRIMARY KEY,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(100) NOT NULL
    )
";
if ($conn->query($createUsersTable) === TRUE) {
    echo "Table 'users' created successfully<br>";
} else {
    die("Error creating 'users' table: " . $conn->error);
}

$conn->close();
?>
