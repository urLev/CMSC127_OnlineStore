<?php
require_once __DIR__ . "/../config.php";
$result = $connection->query("SELECT s.CompanyName, s.ContactPerson, s.PhoneNumber, u.FirstName, u.LastName FROM `Supplier` s JOIN `User` u ON s.UserID = u.UserID");
?>
<link rel="stylesheet" href="../style.css">
<h2>Supplier List</h2>
<button onclick="window.location.href='dashboard.php'">Back</button>
<table>
    <tr><th>Company</th><th>Contact Person</th><th>Phone</th><th>Owner</th></tr>
    <?php while($r = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $r['CompanyName'] ?></td>
        <td><?= $r['ContactPerson'] ?></td>
        <td><?= $r['PhoneNumber'] ?></td>
        <td><?= $r['FirstName'] . ' ' . $r['LastName'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
