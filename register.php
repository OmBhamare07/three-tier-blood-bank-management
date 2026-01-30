<?php include 'config/db.php'; ?>

<form method="post">
<input type="text" name="user" placeholder="Username">
<input type="password" name="pass" placeholder="Password">
<button name="reg">Register</button>
</form>

<?php
if(isset($_POST['reg'])){
  $u=$_POST['user'];
  $p=md5($_POST['pass']);
  $conn->query("INSERT INTO users VALUES (NULL,'$u','$p')");
  echo "User Created";
}
?>
