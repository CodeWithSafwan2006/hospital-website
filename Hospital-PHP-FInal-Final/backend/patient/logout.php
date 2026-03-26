<?php
session_start();
session_unset();
session_destroy();
header("Location:http://localhost/Hospital-PHP-final-final/");
exit;
?>
