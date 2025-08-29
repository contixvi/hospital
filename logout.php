<?php
session_start();
if (!isset($_SESSION['uname'])) {
  header("Location: login.php?err_msg=you must login first");
}
?>

<?php
session_start();
session_destroy();
header('Location: login.php');
exit;
?>