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
			"BACKGROUND_IMAGE" => "/local/img/impyheaderback.webp",
			"COMPONENT_TEMPLATE" => ".default",
			"SHOW_FILES_MENU" => "Y",
			"SHOW_LOGO_IMAGE" => "Y",			
			"LOGO_IMAGE" => "/local/img/impyheadercron.png",
			"ALT_IMAGE" => "Императорский дом",
			"LINK_LOGO_IMAGE" => "Y",
		)
	);
?>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>