<?php
require_once 'db.php';

$res = $mysqli->query("SELECT * FROM students ORDER BY id ASC");

echo "<h3>Students Table (Ascending Order)</h3>";
echo "<table border='1' cellpadding='6'>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Roll</th>
  <th>DOB</th>
  <th>Hobby</th>
</tr>";

while ($r = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$r['id']}</td>
        <td>" . htmlspecialchars($r['name']) . "</td>
        <td>{$r['roll']}</td>
        <td>{$r['dob']}</td>
        <td>" . htmlspecialchars($r['hobby']) . "</td>
    </tr>";
}

echo "</table>";
echo "<p><a href='index.html'>Back</a></p>";

$mysqli->close();
