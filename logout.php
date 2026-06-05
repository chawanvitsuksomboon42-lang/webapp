<?hp
session_start();
session_destroy();

session_unset();
session_destroy();

header("Location: login.php");
exit;
?>