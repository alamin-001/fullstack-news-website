
<p><?=$message?></p>
<br/>
<?php if(isset($loginLink)){ ?>
    <p>Click here to <a href="/<?=$loginLink?>">Login</a></p>
    <?php
}
if(isset($homeLink)){
    ?>
    <p>Click here to <a href="/<?=$homeLink?>">Return to Home</a></p>
    <?php
}