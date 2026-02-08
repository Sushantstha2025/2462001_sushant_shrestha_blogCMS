<?php

session_start();
// destroys all the occurences of the session variables
session_unset();
session_destroy();
header("Location:index.php");
exit();

?>