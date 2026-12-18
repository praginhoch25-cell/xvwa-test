<?php 
	if (isset($_GET['forward'])){
		$forward=$_GET['forward'];
		$allowed_hosts = array('www.webappsec.org');
		$forward_host = parse_url($forward, PHP_URL_HOST);
		if (strlen($forward)>0 && in_array($forward_host, $allowed_hosts, true)){
			header("Location: ".$forward);
		}
	}
?>