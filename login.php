<?php
// No-login mode: skip the form and go straight to the admin panel.
require_once __DIR__ . '/auto_login.php';
header("Location: super-admin/index.php");
exit();
