<h2>Customer Queries</h2>

<table>
    <?php foreach ($stmt as $contact) { ?>
        <tr>
            <td><?= $contact['name'] ?></td>
            <td><?= $contact['email'] ?></td>
            <td><?= $contact['message'] ?></td>
            <td><a href="/admin/viewContact?id=<?=$contact['id'] ?> ">View</a></td>
            </td>
        </tr>
        <?php } ?>
</table>