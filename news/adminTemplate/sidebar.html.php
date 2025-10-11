<nav>
    <ul>
        <li><a href="/admin/editAddcategory">Add Category</a></li>
        <li><a href="/admin/editAddarticle">Add Article</a></li>
        <li><a href="/admin/categories">List Categories</a></li>
        <li><a href="/admin/articles">List Articles</a></li>
        <li><a href="/admin/contact">List Contacts</a></li>
        <li><a href="/admin/addStaff">Add Staff</a></li>
        <li><a href="/admin/staff">List Staff</a></li>
        <?php if (isset($_SESSION['loggedin'])) { ?>
    		<li><a href="/admin/logout">Logout</a></li>
		<?php } ?>    </ul>
</nav>