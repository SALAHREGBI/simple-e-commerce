<?php
session_start();
session_destroy();
header("Location: superadminloginform.php"); // Redirect to the login page
exit();
?>
