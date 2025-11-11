<?php
session_start();      // start or resume the session
session_unset();      // remove all session variables
session_destroy();    // destroy the session completely

// redirect back to login or homepage
header("Location: loginUser.php");
exit;
?>
