<?php
// I certify that this submission is my own original work. – Dylan Mejia
  session_start();

  if (isset($_SESSION['username']))
  {
    $username = $_SESSION['username'];
	
    destroy_session_and_data();
	echo "You are now logged out! <br>";
	echo "Please <a href='userlogin.php'><button>Click here</button></a> to log in.";
  }
  else 
	echo "Please <a href='userlogin.php'><button>Click here</button></a> to log in.";

  function destroy_session_and_data()
  {
    $_SESSION = array();
    setcookie(session_name(), '', time() - 2592000, '/');
    session_destroy();
  }
?>
