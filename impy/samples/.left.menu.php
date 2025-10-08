<?php
	if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

	/* --------------------- ================= - Статические пункты меню */
	$aMenuLinks = Array(
		Array(
			"Примеры компонентов", 
			"./components/", 
			Array(), 
			Array(), 
			"" 
		),
	);

	/* --------------------- ================= - Подключение динамического меню Нетологии*/
	require_once ".left.menu.netology.php";

?>