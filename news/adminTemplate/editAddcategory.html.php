<h2><?=$header?></h2>
<form action="/admin/editAddcategory<?= isset($_GET['id']) ? '?id=' . $_GET['id'] : '' ?>" method="POST">    
    <label>Category name:</label>
    <input type="text" name="category[name]" value="<?= $category['name'] ?? '' ?>" />
    <input type="submit" value="Submit" name="submit" />
</form>