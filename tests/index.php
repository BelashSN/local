<?php
	require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
	$APPLICATION->SetTitle('Тесты...');
?>

<style>
	a {
		font-size: 1.3em;
	}
</style>

<a href='./components/work_test.php'>- 00 - Рабочий тест</a><br>
<a href='./components/inner_header.php'>- 01 - Тест заголовка страницы</a><br>
<a href='./components/inner_logo.php'>- 02 - Тест внутреннего логотипа страницы</a><br>
<a href='./components/user_card.php'>- 03 - Тест карточки пользователя</a><br>
<a href='./components/selest_contact.php'>- 04 - Тест выбора контакта</a><br>

<?php 
	require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
	// @php-ignore
	// @ts-ignore		
?>