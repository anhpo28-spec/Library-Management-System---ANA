<?php
	$host = "localhost";
	$user = "root";
	$password = "";
	$database = "library_management_system";

	// Create connection
	$conn = mysqli_connect($host, $user, $password, $database);
    // echo "Connected successfully";

	// Check connection
	if (!$conn) {
    	die("Connection failed: " . mysqli_connect_error());
	}
	mysqli_set_charset($conn, 'utf8mb4');
?>