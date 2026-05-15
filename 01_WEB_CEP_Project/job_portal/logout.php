<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: /job_portal/login.php");
exit();
