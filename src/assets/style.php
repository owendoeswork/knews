<?php
header("Content-type: text/css");

include "../settings.php";

// test commit

if(isset($_COOKIE['theme'])) {
	if($_COOKIE['theme'] == 'default') {
		$color = 'black';
		$font_family = "'Roboto Mono', monospace";
		$border = '5px solid black';
		$background = '#FFFFE0';
		$postbackground ='white';
		$postcolor = 'black'; 
		$buttoncolor= '#FFFFE0';
		$buttontextcolor = 'black';
		$buttonhovercolor = 'black';
		$buttonhovertextcolor = 'white';
		$boxshadow = '10px 10px darkgray';
	} else if($_COOKIE['theme'] == 'light') {
		$color = 'black';
		$font_family = "'Roboto Mono', monospace";
		$border = '5px solid black';
		$background = 'white';
		$postbackground ='white';
		$postcolor = 'black'; 
		$buttoncolor= 'white';
		$buttontextcolor = 'black';
		$buttonhovercolor = 'black';
		$buttonhovertextcolor = 'white';
		$boxshadow = '10px 10px darkgray';
	} else if($_COOKIE['theme'] == 'dark') {
		$color = 'white';
		$font_family = "'Roboto Mono', monospace";
		$border = '5px solid black';
		$background = '#18212e';
		$postbackground ='#242726';
		$postcolor = 'white'; 
		$buttoncolor= '#18212e';
		$buttontextcolor = 'white';
		$buttonhovercolor = 'black';
		$buttonhovertextcolor = 'white';
		$boxshadow = '10px 10px #07131d';
	} else {
		$color = 'black';
		$font_family = "'Roboto Mono', monospace";
		$border = '5px solid black';
		$background = '#FFFFE0';
		$postbackground ='white';
		$postcolor = 'black'; 
		$buttoncolor= '#FFFFE0';
		$buttontextcolor = 'black';
		$buttonhovercolor = 'black';
		$buttonhovertextcolor = 'white';
		$boxshadow = '10px 10px darkgray';
	}
} else {
	$color = 'black';
	$font_family = "'Roboto Mono', monospace";
	$border = '5px solid black';
	$background = '#FFFFE0';
	$postbackground ='white';
	$postcolor = 'black'; 
	$buttoncolor= '#FFFFE0';
	$buttontextcolor = 'black';
	$buttonhovercolor = 'black';
	$buttonhovertextcolor = 'white';
	$boxshadow = '10px 10px darkgray';
}


?>
body {
	color: <?=$color?>;
	background-color: <?=$background?>;
	font-family: <?=$font_family?>;
}

a, a:visited {
	color: <?=$color?>;
}

svg#themebutton:hover{
     fill:red;
     cursor:pointer; /*to change the cursor*/
    }

logo {
	color: <?=$color?>;
	display: inline-block;
	width: 30%;
}

.topmenubar {
	overflow: hidden;
	display: inline-block;
}

.topmenubar a {
	background-color: <?=$buttoncolor?>;
	float: left;
	color: <?=$buttontextcolor?>;
	text-align: center;
	padding: 20px 18px;
	text-decoration: none;
	font-size: 17px;
	transition: background-color 1s, color 1s;
}

.topmenubar a:hover {
	background-color: <?=$buttonhovercolor?>;
	color: <?=$buttonhovertextcolor?>;
	transition: background-color 1s, color 1s;
}

.post {
	width: 30%;
	min-width: 250px;
	max-width: 425px;
	display: inline-block;
	margin: 0 auto; 
	background-color: <?=$postbackground?>;
	color: <?=$postcolor?>;	
	box-shadow: <?=$boxshadow?>;
	border: <?=$border?>;
}

.post a {
	color: <?=$buttontextcolor?>;
	padding: 12px 10px;
	text-decoration: none;
	font-size: 17px;
	transition: background-color 1s, color 1s;
}

.post a:hover {
	background-color: <?=$buttonhovercolor?>;
	color: <?=$buttonhovertextcolor?>;
	transition: background-color 1s, color 1s;
}

.post h2,p {
	margin: 20px;
}

.text {
	width: 50%;
	min-width: 300px; 
	max-width: 600px;
	box-shadow: <?=$boxshadow?>;
	margin: 0 auto;
	border: <?=$border?>;
	background-color: <?=$postbackground?>;
	color: <?=$postcolor?>;	
}

.text h2,p {
	margin: 20px;
}

.messagebox {
	border: <?=$border?>; 
	margin: 0 auto; 
	width: 30%; 
	background-color: <?=$postbackground?>;
	color: <?=$postcolor?>;	
	box-shadow: <?=$boxshadow?>; 
	min-width: 250px; 
	max-width: 500px;
}

svg {
	border-radius: 5px;
	padding: 10px
	width: 50px;
	border: 2px solid black;
	background-color: white;
	transition: background-color 1s, color 1s;
}

svg:hover {
	fill: white;
	background-color: black;
	transition: background-color 1s, color 1s;
}

.button {
	color: <?=$buttontextcolor?>;
	padding: 12px 10px;
	text-decoration: none;
	font-size: 17px;
	transition: background-color 1s, color 1s;
}

.button:hover {
	background-color: <?=$buttonhovercolor?>;
	color: <?=$buttonhovertextcolor?>;
	transition: background-color 1s, color 1s;
}



.cookie-bar {
	position: fixed;
	z-index: 100; 
	bottom: 0; 
	left: 0;
	width: 100%;
	background-color: <?=$postbackground?>;
	border: <?=$border?>;
	color: <?=$postcolor?>;	
}