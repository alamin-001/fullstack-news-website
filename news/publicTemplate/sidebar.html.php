
<nav>
    <ul>
        <?php foreach ($categories as $category): ?>
            <li><a href="/public/news?id=<?=$category['id'] ?>"><?= $category['name'] ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>