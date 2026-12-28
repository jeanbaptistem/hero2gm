<?php
include('include/session.php');

$_SESSION = array();
session_destroy();
header('Location: index.php');
