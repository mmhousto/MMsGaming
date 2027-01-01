<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
    require_once "config.php";

    $username = $_SESSION['username'] ?? null;
    $id = $_SESSION['id'] ?? null;
	$ownCursor = $_SESSION['ownCursor'] ?? null;
	$cursor = $_SESSION['CursorC'] ?? null;

$ownCursor = player_custom($link, $id ?? null)['ownCursor'];

$cursor = player_custom($link, $id ?? null)['CursorC'];

$cursor = safe_image_url($cursor);
if ($ownCursor == 1 && $cursor !== null) {
	echo "url(\"$cursor\"), auto";
} 	else {
	echo 'auto';
}

	


?>