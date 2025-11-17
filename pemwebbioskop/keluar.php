
<?php
session_start();
session_destroy();
header("Location: masuk.php?status=logout");
?>
