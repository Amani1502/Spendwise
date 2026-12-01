<?php
require_once 'includes/functions.php';
redirect(empty($_SESSION['uid']) ? 'login.php' : 'dashboard.php');
