
<?php
$server = 'localhost';
$username = 'root';
$password = '';

$conn1 = new mysqli($server, $username, $password, '',3306);

$database = 'CREATE DATABASE testing03Iri30rfku';
try {
    if(mysqli_query($conn1,$database) === true){
    
        echo "passed, everyone can go home now.";
        
    } else {
        die($conn->error);
    }
} catch (Exception $e) {
    echo $e->getMessage();
}

$conn = new mysqli($server, $username, $password, 'testing03Iri30rfku',3306);

if ($conn->connect_error) {

    echo 'There is an error.';

    die("Connection failed: " . $conn->connect_error);
}

//$conn->close();
?>