<?php
session_start();
session_destroy();
header("Location: Fournisseurslogin.php"); // Redirect to the login page
exit();
?>
