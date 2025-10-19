<?php
session_start();
session_unset();
session_destroy();
header("Location: index.php"); // or home.php
exit();
?>
