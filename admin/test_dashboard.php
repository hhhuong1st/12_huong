<?php
session_start();
$_SESSION['user_id'] = 1;
$_GET['page'] = 'dashboard';
require 'index.php';
