<h2><?=$header?></h2>
<form action="/admin/editAddarticle<?= isset($_GET['id']) ? '?id=' . $_GET['id'] : '' ?>" method="POST"><label>Category</label>
    <select name="article[categoryId]">
        <?php foreach ($categories as $category) { ?>
            <option value="<?= $category['id'] ?>" <?php if (($article['categoryId'] ?? '')  == $category['id']) echo 'selected="selected"'; ?>><?= $category['name'] ?></option>
        <?php } ?>
    </select>
    <input type="hidden" name="article[staff_id]" value="<?= $article['staff_id'] ?? '' ?>" required/>
    <label>Article title:</label>
    <input type="text" name="article[title]" value="<?= $article['title'] ?? '' ?>" required/>
    <label>Article text:</label>
    <textarea name="article[description]" required><?= $article['description'] ?? '' ?></textarea>
    <input type="submit" value="Submit" name="submit" />
</form>