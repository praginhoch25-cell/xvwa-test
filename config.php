<?php
$XVWA_WEBROOT = "";
$mail_password = "tHVQA4mPaM2thA";
$api_secret_key = "572e60a4b46b52b28e04f88f376bd21d";
$host = "localhost";
$dbname = 'xvwa';
$user = "root";
$pass = "";
$conn = new mysqli($host,$user,$pass,$dbname);
$conn1 = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
$conn1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
