<?php
session_start();

include "UtilityFunction.php";
include "GuestbookFunction.php";
include "unit4/DB.php";

$db_handle = new DB();
$gfn = new GuestbookFunction();
