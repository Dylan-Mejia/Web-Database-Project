<?php
// I certify that this submission is my own original work. – Dylan Mejia
require_once 'dblogin.php';

session_start();

try {
    $pdo = new PDO($attr, $user, $pass, $opts);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = htmlentities($_POST['username']);
    $password = htmlentities($_POST['password']);

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);

    if (!$stmt->rowCount()) {
        echo "Invalid username or password. Please <a href='userlogin.php'><button>Try again</button></a>";
        exit;
    }

    $row = $stmt->fetch();
    $hashedPassword = $row['password'];

    if (password_verify($password, $hashedPassword)) {
        $_SESSION['username'] = $username;
        header("Location: mainMenu.php");
        exit;
    } else {
        echo "Invalid username or password. Please <a href='userlogin.php'><button>Try again</button></a>";
    }
} else {
    echo "Please <a href='userlogin.php'><button>Click Here</button></a> to log in.";
}
?>
