<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
    require_once "config.php";

    $username = $_SESSION['username'] ?? null;
    $id = $_SESSION['id'] ?? null;
	$ownFont = $_SESSION['ownFont'] ?? null;
	$font = $_SESSION['Font'] ?? null;

$ownFont = player_custom($link, $id ?? null)['ownFont'];

$font = player_custom($link, $id ?? null)['Font'];

$font = safe_font_name($font);
if ($ownFont == 1 && $font !== null) {
	echo $font;
} 	else {
	echo 'arial';
}

	


?>