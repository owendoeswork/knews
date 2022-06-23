		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400&display=swap" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="assets/style.php"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	<body>
		<logo style="width: 350px;">
			<h1 style="margin-left:20px">knews.place</h1>
			<p style="margin-top:-20px; margin-left:20px;">Your gateway to information</p>
		</logo>
		<div class="topmenubar">
			<a href="index">Homepage</a>
			<a href="articles">Articles</a>
			<a href="donate.php">Donate</a>
			<a href="about.php">About</a>
			<a href="login.php">Log In</a>
			<a href="register.php">Register</a>
			<?php
				if(isset($_COOKIE['consent']) && $_COOKIE['consent'] == '1'){
					echo '<a href="settings.php">Settings</a>';
				}
			?>
		</div>
		<br>