<?php
session_start();
session_destroy();
header("Location: management.html");
exit();
?>