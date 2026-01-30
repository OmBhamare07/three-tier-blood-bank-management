<?php include 'config/db.php'; ?>

<table border="1">
<tr>
<th>Name</th><th>Blood</th><th>City</th><th>Date</th>
</tr>

<?php
$r=$conn->query("SELECT * FROM donors");
while($row=$r->fetch_assoc()){
echo "<tr>
<td>{$row['name']}</td>
<td>{$row['blood_group']}</td>
<td>{$row['city']}</td>
<td>{$row['donated_date']}</td>
</tr>";
}
?>
</table>
