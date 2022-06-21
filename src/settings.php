<?php
	if(isset($_COOKIE['consent'])) {
		if(!isset($_COOKIE['theme']) && $_COOKIE['consent'] == '1') {
			setcookie('theme', 'default', time() + (86400 * 30), '/');
		}
	}
	
	if(isset($_COOKIE['consent']) == '1') {
		if(!empty($_GET['theme']) && $_COOKIE['consent'] == '1'){
			$theme = htmlspecialchars($_GET['theme']);
			setcookie('theme', $theme, time() + (86400 * 30), '/');
			header("Location: index");
		} else if(!empty($_GET['theme']) && $_COOKIE['consent'] == '0') {
			echo '<p>you dont have cookies enabled dingus</p>';
		}
	}
	
	if(!empty($_GET['accept'])){
		$accept = htmlspecialchars($_GET['accept']);
		setcookie('consent', $accept, time() + (86400 * 30), '/');
		header("Location: index");
	}
?>