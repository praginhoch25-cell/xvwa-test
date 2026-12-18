<?php
	session_start();
	$uname = $_POST['username'];
	$password = md5($_POST['password']);
	$ActiveUser = '';
	include_once('config.php');
	$sql = "select username from users where username='" . $uname . "' and password='" . $password . "'";
	$stmt = $conn1->query($sql);
	while($rows = $stmt->fetch(PDO::FETCH_NUM)){
		$ActiveUser = $rows[0];
	}
	if(!empty($ActiveUser)){
		$_SESSION['user'] = $ActiveUser;
	}
	header("Location: /xvwa/");
	
?>
