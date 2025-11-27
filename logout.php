<?php
session_start();
session_unset();
session_destroy();
header('Location: system.html'); // login page or public home
exit;
?>
