<h2>Categories</h2>

<table>
    <?php foreach ($stmt as $category) { ?>
        <tr>
            <td><?= $category['name'] ?> </td>
            <td><a href="/admin/editAddcategory?id=<?= $category['id'] ?>">Edit</a></td>
            <td><a href="/admin/deletecategory?id=<?= $category['id'] ?>">Delete</a></td>
            </td>
        <?php } ?>
</table>