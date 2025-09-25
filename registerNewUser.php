<h3>User Registration Form</h3>

<form id="registration" method="post" action="registerNewUser.php">
    Email: <input type="email" id="email" name="email" required><br>
    Username: <input type="text" id="username" name="username" required><br>
    Password: <input type="password" id="password" name="password" required><br>
    Confirm Password: <input type="password" id="confirmPassword" name="confirmPassword" required><br>
    <input type="submit" value="Register">
</form>

<script>
    document.getElementById("registration").onsubmit = function(e) {
        const email = document.getElementById("email").value;
        const username = document.getElementById("username").value;
        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("confirmPassword").value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const usernameRegex = /^[a-zA-Z0-9_]{6,}$/;
        const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

        if (!emailRegex.test(email)) {
            alert("Invalid email format.");
            e.preventDefault();
        } else if (!usernameRegex.test(username)) {
            alert("Username must be at least 6 characters long.");
            e.preventDefault();
        } else if (!passwordRegex.test(password)) {
            alert("Password must be at least 8 characters long, include one uppercase, one lowercase, and one number.");
            e.preventDefault();
        } else if (password !== confirmPassword) {
            alert("Passwords do not match.");
            e.preventDefault();
        }
    };
</script>

<?php
// I certify that this submission is my own original work. – Dylan Mejia
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = 'localhost';
    $username = 'userfa24';
    $password = 'pwdfa24';
    $database = 'bcs350fa24';

    $conn = new mysqli($host, $username, $password, $database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $email = htmlspecialchars($_POST['email']);
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $confirmPassword = htmlspecialchars($_POST['confirmPassword']);

    if ($password !== $confirmPassword) {
        echo "Passwords do not match. Please try again.<br>";
        exit;
    }

    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Username is already taken. Please choose a different username<br>";
        exit;
    }

    $stmt->close();

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "Registration complete! Please <a href='userlogin.php'><button> Click Here</button></a> to log in.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
