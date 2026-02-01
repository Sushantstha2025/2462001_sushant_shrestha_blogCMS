<?php 
session_start();

$host = "localhost";
$db = "np03cs4a240100";
$user = "np03cs4a240100";
$password = "RWxyIQMuEx";

try{
	$pdo = new PDO("mysql:host=$host; dbname=$db; charset=utf8mb4", $user, $password);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}

catch(PDOException $e){
	die("Connection failed: ".$e->getMessage());
}


?>