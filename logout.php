<?php
session_start();
session_destroy();
session_start();
$_SESSION['success_message'] = "You have successfully logged out.";
header("Location: /New folder/login.php");
exit();
?>
