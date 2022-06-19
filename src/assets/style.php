<?php
header("Content-type: text/css");

include "../settings.php";
$font_family = "'Roboto Mono', monospace";
$border = '5px solid black';
?>
body {
	background-color: #FFFFE0;
	font-family: <?=$font_family?>;
}

logo {
	display: inline-block;
	width: 30%;
}

.topmenubar {
	overflow: hidden;
	display: inline-block;
}

.topmenubar a {
	float: left;
	color: black;
	text-align: center;
	padding: 20px 18px;
	text-decoration: none;
	font-size: 17px;
	transition: background-color 1s, color 1s;
}

.topmenubar a:hover {
	background-color: black;
	color: white;
	transition: background-color 1s, color 1s;
}

.post {
	width: 30%;
	min-width: 250px;
	max-width: 425px;
	display: inline-block;
	background-color: white;
	box-shadow: 10px 10px darkgray;
	border: <?=$border?>;
	margin: 0 auto; 
}

.post a {
	color: black;
	padding: 12px 10px;
	text-decoration: none;
	font-size: 17px;
	transition: background-color 1s, color 1s;
}

.post a:hover {
	background-color: black;
	color: white;
	transition: background-color 1s, color 1s;
}

.post h2,p {
	margin: 20px;
}

.text {
	width: 50%;
	min-width: 300px; 
	max-width: 600px;
	box-shadow: 10px 10px darkgray;
	margin: 0 auto;
	border: <?=$border?>;
	background-color: white;
}

.text h2,p {
	margin: 20px;
}

.messagebox {
	border: <?=$border?>; 
	margin: 0 auto; 
	width: 30%; 
	background-color: white; 
	box-shadow: 10px 10px darkgray; 
	min-width: 250px; 
	max-width: 500px;
}