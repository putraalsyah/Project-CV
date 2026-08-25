<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
do_logout();
header('Location: ' . url('login.php?msg=logout'));
exit;
