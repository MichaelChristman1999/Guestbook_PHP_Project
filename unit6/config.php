<?php
session_start();

define('HOST', 'localhost');
define('USER', 'root');
define('PASS', '');
define('DB', 'christmm16_stocks');
define('TABLE_STOCK','stock');
define('DRIVER', 'mysql');

include "unit6/functions.php";
include "DB.php";

$db = new DB();
$sfn = new StockFunction();