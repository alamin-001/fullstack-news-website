<!DOCTYPE html>
<html>
	<head>
		<link rel="stylesheet" href="/styles.css"/>
        <meta name="summary" content="Assignment 2024" />
		<title> <?=$title?> </title>
	</head>
	<body>
		<header>
			<section>
				<h1>Northampton News</h1>
			</section>
		</header>
		<nav>
			<ul>
				<li><a href="/public/home">Home</a></li>
				<li><a href="/public/latest">Latest Articles</a></li>
				<li><a href="#">Select Category</a>
					<?php require '../publicTemplate/categories-list.html.php'; ?>
				</li>
				<li><a href="/public/contact">Contact us</a></li>
				<li><a href="/public/advertise">Advertise with us</a></li>
				<?php if (isset($_SESSION['userloggedin'])) { ?>
    				<li><a href="/public/logout">Logout</a></li>
				<?php } ?>
			</ul>
		</nav>
		<img src="/images/banners/randombanner.php" />
		<main>
            <?= $sidebar ?>
            <article>
                <?=$content ?>
            </article>

</main>

<footer>
    &copy; Northampton News <?=date('Y')?>
</footer>
</body>
</html>
