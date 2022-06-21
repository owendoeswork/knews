<?php
	if(!isset($_COOKIE['theme']) && $_COOKIE['consent'] == '1' && isset($_COOKIE['consent'])) {
		setcookie('theme', 'default', time() + (86400 * 30), '/');
	}
	
	//probably need to work on this code to include some '&&'s
	// i did it
	//thanks :)
	if(isset($_COOKIE['consent']) && $_COOKIE['consent'] == '1' && !empty($_GET['theme'])){
		$theme = htmlspecialchars($_GET['theme']);
		setcookie('theme', $theme, time() + (86400 * 30), '/');
		header("Location: index");
	}
	
	if(!empty($_GET['accept'])){
		$accept = htmlspecialchars($_GET['accept']);
		setcookie('consent', $accept, time() + (86400 * 30), '/');
		header("Location: index");
	}
?>
