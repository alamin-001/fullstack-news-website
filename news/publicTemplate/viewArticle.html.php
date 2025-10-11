<?php 
    //var_dump($articles);?>

    <?php if (!empty($articles['image']) ) { ?>
        <img src="/<?= $articles['image'] ?>" alt="Article Image" style="max-width: 100%;">
<?php } ?>
    <h2> <?= $articles['title'] ?></a></h2>
    <h3>Article written by: <a href="/public/author?id=<?=$author['id']?>"><?= $author['username'] ?></a></h3>
    <em> <?= $articles['date'] ?> </em>
    <hr />
    <br/>
    <p> <?= $articles['description'] ?> </p>

    <?php if (!isset($_SESSION['userloggedin'])) { ?>
        <hr />
        <p><strong><a href="/public/userLogin">Login</a> or <a href="/public/userRegistration">Register</a> to comment</strong></p>

    <?php } else { ?>
        <form action="/public/userComments" method="POST">
            <input type="hidden" name="comment[article_id]" value="<?= $articles['id'] ?>" />
            <input type="hidden" name="comment[user_id]" value="<?= $_SESSION['user'] ?>" />
            <label for="comment">Comment:</label>
            <textarea id="comment" name="comment[comment]" required></textarea>
            <input type="submit" name="submit" value="Submit Comment" />
        <?php } ?>

    
        <?php if (count($comments) === 0) { ?>
            <p>Be the first to comment</p>
        <?php } else { ?>
            <h2>Comments:</h2>
            <?php foreach ($comments as $comment) { ?>
            <hr />
            <h3><?=$user['name'] ?? null ?></h3>
            <h3><?= $user['email'] ?? null ?></h3>
            <p> <?= $comment['comment'] ?> </p>
            <em> <?= $comment['date'] ?> </em>
            <br/>
        <?php } ?>
        <?php } ?>