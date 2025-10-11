<h2>Articles</h2>

<table>

    <?php foreach ($stmt as $article) { ?>
        <tr>
            <td><?= $article['title'] ?></td>
            <td><a href="/admin/editAddarticle?id=<?=$article['id'] ?> ">Edit</a></td>
            <td><a href="/admin/deletearticle?id=<?=$article['id'] ?> ">Delete</a></td>
            </td>
        <?php } ?>
</table>