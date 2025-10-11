<h2>Employees</h2>
<table>
    <?php foreach ($stmt as $staff) { ?>
        <tr>
            <td><?= $staff['username'] ?> </td>
            <td><a href="/admin/deleteStaff?id=<?= $staff['id'] ?>">Delete</a></td>
            </td>
        </tr>
        <?php } ?>
</table>
<?php
