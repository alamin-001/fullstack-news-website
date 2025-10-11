<!DOCTYPE html>
<html>

<head>
	<link rel="stylesheet" href="/styles.css" />
	<meta name="summary" content="Assignment 2024" />
	<title><?= $title ?></title>
</head>

<body>
	<header>
		<section>
			<h1>Northampton News</h1>
		</section>
	</header>
	<img src="/images/banners/randombanner.php" />
	<main>
		<nav>
			<ul>
				<?php if (!isset($_SESSION['loggedin'])) { ?>
					<li><a href="/admin/home">Login</a></li>
				<?php } ?>
				<li><a href="/admin/editAddcategory">Add Category</a></li>
				<li><a href="/admin/editAddarticle">Add Article</a></li>
				<li><a href="/admin/categories">List Categories</a></li>
				<li><a href="/admin/articles">List Articles</a></li>
				<li><a href="/admin/contact">List Contacts</a></li>
				<li><a href="/admin/addStaff">Add Staff</a></li>
				<li><a href="/admin/staff">List Staff</a></li>
				<?php if (isset($_SESSION['loggedin'])) { ?>
					<li><a href="/admin/logout">Logout</a></li>
				<?php } ?>
			</ul>
		</nav>
		<article>
			<?= $content ?>
		</article>
	</main>
	<footer>
		&copy; Northampton News <?= date('Y') ?>
	</footer>
</body>

</html>