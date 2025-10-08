<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
	$APPLICATION->SetTitle("Заказы bitrix");    
	//------------------
	use Bitrix\Main\Page\Asset;	
	Asset::getInstance()->addCss($APPLICATION->sDirPath . "style.css");
?>

<!-- --------------------- ================= - Тело страницы -->
<div id="desktop_orders_body">
	<!-- --------------------- - Вывод копмонента - Логотип страницы -->
	<div id="desktop_orders_header">
		<?php
			$APPLICATION->IncludeComponent(
				"samples:inner.logo",
				".default",
				Array(
					"BACKGROUND_IMAGE" => "/local/img/impyheaderback.webp",
					"COMPONENT_TEMPLATE" => ".default",
					"SHOW_HEADER_TEXT" => "Y",
					"HEADER_TEXT" => "Заказы Bitrix - 1C",
					"SHOW_FILES_MENU" => "Y",
					"FILES_PATCHES" => $APPLICATION->sDirPath,
					"SHOW_LOGO_IMAGE" => "Y",			
					"LOGO_IMAGE" => "/local/img/impyheadercron.png",
					"ALT_IMAGE" => "Императорский дом",
					"LINK_LOGO_IMAGE" => "N",
				)
			);
		?>
	</div>

	<!-- --------------------- - Вывод копмонента - Заказы из 1С -->
	<div id="desktop_orders_content">
		<h3>Тут обязательно будут заказы, засинхроненные из 1С</h3>
		<hr>
		<img src="https://1c.ru/static/images/logo.png">
	</div>
</div>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>