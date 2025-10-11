<h2>Contact Information</h2>
<?php foreach ($stmt as $contact) { ?>
    
    <h3>Name: <?=$contact['name']?> </h3>
    <h3>Email: <?= $contact['email']?> </h3>
    <h3>Mobile Number: <?=$contact['telephone']?> </h3>
    <hr/>
    <!-- <h2>Message</h2> -->
    <p> <?=$contact['message']?> </p>
    <form action="/admin/viewContact?id="<?=$_GET['id']?> method="POST">
    <label for="status">Responded</label>
    <input type="hidden" name="contact[status]" value="NOT RESPONDED" /> 
    <input type="checkbox" name="contact[status]" value="RESPONDED" <?php if ($contact['status'] == 'RESPONDED') echo 'checked'; ?> />
    <input type="hidden" name="contact[id]" value="<?= $contact['id'] ?>" />    
    <input type="submit" value="Confirm" name="submit" />
    </form>
<?php } ?>
