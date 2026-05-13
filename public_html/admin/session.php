<?php
	ini_set("session.gc_maxlifetime",3*60*60);
	ini_set("session.gc_probability",1);
	ini_set("session.gc_divisor",1);
	date_default_timezone_set('Asia/Kolkata');
	//error_reporting(0);
	error_reporting(E_ALL);
	ini_set('display_errors', '1');  
	session_start();

    $inactive = 108000;
	$_SESSION['bazarvillacurrency_value']=1;
	$_SESSION['bazarvillacurrency_symbol']="Rs.";
	$_SESSION['bazarvillacurrency_id']=5;
	
?>
