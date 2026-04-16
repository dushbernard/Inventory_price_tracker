<?php
// Redirect old pages/login.php requests to the actual login page at project root.
header('Location: ../login.php');
exit;
?>