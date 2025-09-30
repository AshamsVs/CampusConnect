<?php

session_start();        // make sure we have access to the session
session_unset();        // remove all session variables
session_destroy();      // destroy the session itself (cookie)

header('Location: login.html');   // back to the login screen
exit;
?>
