<?php
session_start();
session_unset();
session_destroy();

// Go UP one folder to find index.php
header("Location: ../index.php");
exit();
?>