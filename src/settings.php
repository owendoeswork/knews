<?php
	if(!isset($_COOKIE['theme'])) {
		setcookie('theme', 'default', time() + (86400 * 30), '/');
	}
	
	if(!empty($_GET['theme'])){
		$theme = htmlspecialchars($_GET['theme']);
		setcookie('theme', $theme, time() + (86400 * 30), '/');
		header("Location: index");
	}
?>