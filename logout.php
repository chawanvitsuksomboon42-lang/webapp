<?php
session_start();
// Unset all session variables and destroy the session
session_unset();
session_destroy();

header("Location: login.php");
exit;
?>