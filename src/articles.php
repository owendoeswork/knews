<title>knews.place - Donate</title>

<?php
	include "settings.php";
	include "headertop.php";
	include 'db.php';
	
	echo 'Connection';

	$title = "";
	$date = "";
	$poster = "";
	$author = "";
	$text = "";
	
	if(!empty($_GET['id'])){
		$id = htmlspecialchars($_GET['id']);
		
		$sql = $conn->prepare("select * from texts where id=?");
		$sql->bind_param('i',$id);
		$sql->execute();
		$result = $sql->get_result();
		$row = $result->fetch_assoc();
		
		$title = $row['title'];
		$date = $row['date'];
		$poster = $row['poster'];
		$author = $row['author'];
		$text = $row['text'];
	
		echo '<title>' . $title . ' - knews.place</title>';
		include "headerbottom.php";
	
		echo '<div class="text">
				<h2><img src="assets/images/pin-removebg.png" style="width: 32px;">' . $title . '</h2>
				<p>Posted on: ' . $date . '<br>
				Posted by: ' . $poster . '<br>
				Authored by: ' . $author . '</p>
				<hr>
				<p>' . $text . '<p>
		</div>';
	} else {
		
		$sql = $conn->prepare("SELECT
            id,
			title,
            date,
            poster,
			author,
			text
        FROM
            texts");
		$sql->execute();
		$result = $sql->get_result();
		
		echo '<title>Articles - knews.place</title>';
		include "headerbottom.php";
		/*
			TODO:
				-Add a list of articles availible via the SQL database.
				-Make UI for these preview boxes
				-Allow articles to be searched, using exisitng databse.
		*/
		
		while($row = mysqli_fetch_assoc($result)) {               
			echo '<div class="post">';
				echo '<h2>' . $row['title'] . '</h2>
					<p><i>' . $row['date'] . '</i><br>
					Posted by: ' . $row['poster'] . '<br>
					Authored by: ' . $row['author'] . '<br><br>
					<a href="articles?id=' . $row['id'] . '">Read Article</a>';
			echo '</div>';
        }
		
	}
	
	include 'footer.php';
?>