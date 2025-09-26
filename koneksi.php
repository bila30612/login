<?php
error_reporting(0);
session_start();
$host = "localhost";
$Username = "root";
$Password = "";
$databasename = "db_tb_login";
$connection = mysqli_connect($host, $Username, $Password,) or die (mysqli_error());
mysql_select_db($databasename,$connection) or die (mysqli_error());
?>