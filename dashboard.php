<?php session_start(); if(!isset($_SESSION['user'])) header("Location:index.php"); ?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="donate.php">Add Donation</a><br>
<a href="donors.php">View Donors</a><br>
<a href="logout.php">Logout</a>
