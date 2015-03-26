<?php

/*=============================================
Helpers varios del blog
=============================================*/

function e($text){
	return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function redirect($url){
	header('Location: '.$url);
	exit;
}

function flash($key, $value = null){

	if($value === null){
		$message = isset($_SESSION['flash'][$key]) ? $_SESSION['flash'][$key] : '';
		unset($_SESSION['flash'][$key]);
		return $message;
	}

	$_SESSION['flash'][$key] = $value;

}

/* Genera el slug de un título */
function slugify($text){

	$text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
	$text = preg_replace('/[^a-zA-Z0-9\s]/', '', $text);
	$text = strtolower(trim($text));

	return preg_replace('/\s+/', '-', $text);

}

function format_date($date){
	return date('d/m/Y', strtotime($date));
}

/* Recorta un texto por palabras completas */
function excerpt($text, $length = 220){

	if(strlen($text) <= $length){
		return $text;
	}

	$cut = substr($text, 0, $length);
	$cut = substr($cut, 0, strrpos($cut, ' '));

	return rtrim($cut, '.,;:');

}
