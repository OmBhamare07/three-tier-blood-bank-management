<?php include 'config/db.php'; ?>

<form method="post">
<input name="name" placeholder="Name">
<input name="blood" placeholder="Blood Group">
<input name="age" placeholder="Age">
<input name="phone" placeholder="Phone">
<input name="city" placeholder="City">
<button name="save">Save</button>
</form>

<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO donors VALUES (
NULL,
'$_POST[name]',
'$_POST[blood]',
'$_POST[age]',
'$_POST[phone]',
'$_POST[city]',
CURDATE()
)");
echo "Donation Saved";
}
?>
