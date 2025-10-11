<?php foreach ($articles as $article) { ?>
    <hr />
    <h2><a href="/public/viewArticle?id=<?=$article['id']?> "> <?=$article['title']?></a></h2>
    <?php } ?>
