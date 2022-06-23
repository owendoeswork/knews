<?php
		if(!isset($_COOKIE['consent']) || $_COOKIE['consent'] == '0') {
			echo '
			<div class="cookie-bar">
				<p>This website uses first party cookies to save user settings and keep the website operational. We use no cookies that are unnecessary for the operation of the website.
				If you do not accept cookies, you cannot use this website.</p>
				<a href="settings?accept=1" class="button">I Accept All Cookies</a>
			</div>
			';
		}
	?>
	<div class= 'footer' style="text-align: center; position: fixed; bottom: 0; width: 100% ">Images used in the menu bar are licensed under the <a href="https://creativecommons.org/licenses/by/4.0/">Attribution 4.0 International (CC BY 4.0)</a></p>
	</body>
<html>