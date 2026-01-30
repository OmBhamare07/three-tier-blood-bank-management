<?php session_start(); include 'config/db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<a href = register.php>register</a>
<h2>Blood Bank Login</h2>
<form method="post">
<input type="text" name="user" placeholder="Username" required>
<input type="password" name="pass" placeholder="Password" required>
<button name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
  $u=$_POST['user'];
  $p=md5($_POST['pass']);
  $q=$conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
  if($q->num_rows>0){
    $_SESSION['user']=$u;
    header("Location: dashboard.php");
  } else {
    echo "<p>Invalid Login</p>";
  }
}
?>

</body>
</html>
