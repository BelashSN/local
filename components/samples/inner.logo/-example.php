<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
	$APPLICATION->SetTitle("Тест page.logo...");
?>

<!-- --------------------- ================= - Вывод копмонента - Логотип страницы  -->
<?php
	$APPLICATION->IncludeComponent(
		"samples:inner.logo",
		".default",
		Array(
			"AJAX_MODE" => "N",
			"SHOW_FILES_MENU" => "Y",   
			"SHOW_LOGO_IMAGE" => "Y",			
			"LINK_LOGO_IMAGE" => "Y",
			"SHOW_HEADER_TEXT" => "Y",			
			"COMPONENT_TEMPLATE" => ".default",
			"ALT_IMAGE" => "Императорский дом",			
			"LOGO_IMAGE" => "/local/img/impyheadercron.png",
			"HEADER_TEXT" => "Компонент: Внутренний логотип с заголовком",
		)
	);
?>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>