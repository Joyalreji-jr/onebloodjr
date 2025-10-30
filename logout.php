<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: blindex.html');
exit;
