<?php

	include "session.php";

	if(!isset($_COOKIE['theme']) && isset($_COOKIE['consent']) && $_COOKIE['consent'] == '1') {
		setcookie('theme', 'default', time() + (86400 * 30), '/');
	} else if(isset($_COOKIE['consent']) && $_COOKIE['consent'] == '1' && !empty($_GET['theme'])){
		//probably need to work on this code to include some '&&'s
		// i did it
		//thanks :)
		// ofc bro, hows it going btw
		//im good bro, thanks for asking. How are you?
		$theme = htmlspecialchars($_GET['theme']);
		setcookie('theme', $theme, time() + (86400 * 30), '/');
		header("Location: index");
	} else if(!empty($_GET['accept'])){
		$accept = htmlspecialchars($_GET['accept']);
		setcookie('consent', $accept, time() + (86400 * 30), '/');
		header("Location: index");
	} else {
		include "headertop.php";
		echo '<title>knews.place - Settings</title>';
		include "headerbottom.php";
		if(isset($_COOKIE['consent']) && $_COOKIE['consent'] == '1') {
			echo '
			<div class="messagebox">
				<p>Change the theme</p>
				<div style="display: inline-block;">
					<a href="settings?theme=default">board</a>
					<a href="settings?theme=light"><svg style="enable-background:new 0 0 24 24; width: 50px;" version="1.1" viewBox="0 0 24 24" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><style type="text/css">.st0{display:none;}.st1{display:inline;}.st2{opacity:0.2;fill:none;stroke:#000000;stroke-width:5.000000e-02;stroke-miterlimit:10;}</style><g class="st0" id="grid_system"/><g id="_icons"><path d="M7,12c0,2.8,2.2,5,5,5s5-2.2,5-5s-2.2-5-5-5S7,9.2,7,12z M12,9c1.7,0,3,1.3,3,3s-1.3,3-3,3s-3-1.3-3-3S10.3,9,12,9z"/><path d="M13,5V3c0-0.6-0.4-1-1-1s-1,0.4-1,1v2c0,0.6,0.4,1,1,1S13,5.6,13,5z"/><path d="M19.1,4.9c-0.4-0.4-1-0.4-1.4,0l-1.4,1.4c-0.4,0.4-0.4,1,0,1.4c0.2,0.2,0.5,0.3,0.7,0.3s0.5-0.1,0.7-0.3l1.4-1.4   C19.5,6,19.5,5.3,19.1,4.9z"/><path d="M21,11h-2c-0.6,0-1,0.4-1,1s0.4,1,1,1h2c0.6,0,1-0.4,1-1S21.6,11,21,11z"/><path d="M17.7,16.2c-0.4-0.4-1-0.4-1.4,0s-0.4,1,0,1.4l1.4,1.4c0.2,0.2,0.5,0.3,0.7,0.3s0.5-0.1,0.7-0.3c0.4-0.4,0.4-1,0-1.4   L17.7,16.2z"/><path d="M11,19v2c0,0.6,0.4,1,1,1s1-0.4,1-1v-2c0-0.6-0.4-1-1-1S11,18.4,11,19z"/><path d="M4.9,19.1c0.2,0.2,0.5,0.3,0.7,0.3s0.5-0.1,0.7-0.3l1.4-1.4c0.4-0.4,0.4-1,0-1.4s-1-0.4-1.4,0l-1.4,1.4   C4.5,18,4.5,18.7,4.9,19.1z"/><path d="M2,12c0,0.6,0.4,1,1,1h2c0.6,0,1-0.4,1-1s-0.4-1-1-1H3C2.4,11,2,11.4,2,12z"/><path d="M6.3,4.9c-0.4-0.4-1-0.4-1.4,0s-0.4,1,0,1.4l1.4,1.4C6.5,8,6.8,8.1,7.1,8.1S7.6,8,7.8,7.8c0.4-0.4,0.4-1,0-1.4L6.3,4.9z"/></g></svg></a>
					<a href="settings?theme=dark"><svg style="enable-background:new 0 0 24 24; width: 50px;" version="1.1" viewBox="0 0 24 24" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><style type="text/css">.st0{display:none;}.st1{display:inline;}.st2{opacity:0.2;fill:none;stroke:#000000;stroke-width:5.000000e-02;stroke-miterlimit:10;}</style><g class="st0" id="grid_system"/><g id="_icons"><path d="M12.3,4.9c0.4-0.2,0.6-0.7,0.5-1.1S12.2,3,11.7,3C6.8,3.1,3,7.1,3,12c0,5,4,9,9,9c3.8,0,7.1-2.4,8.4-5.9   c0.2-0.4,0-0.9-0.4-1.2c-0.4-0.3-0.9-0.2-1.2,0.1c-1,0.9-2.3,1.4-3.7,1.4c-3.1,0-5.7-2.5-5.7-5.7C9.4,7.8,10.5,5.9,12.3,4.9z    M15.1,17.4c0.5,0,1,0,1.4-0.1C15.3,18.4,13.7,19,12,19c-3.9,0-7-3.1-7-7c0-2.5,1.4-4.8,3.5-6c-0.7,1.1-1,2.4-1,3.8   C7.4,14,10.9,17.4,15.1,17.4z"/></g></svg></a>			
				</div>
			</div>';
		} else {
			echo '<p>You need to accept cookeis to edit the settings.</p>';
		}
		include "footer.php";
	}
?>
