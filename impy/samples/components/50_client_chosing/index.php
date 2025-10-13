<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
	$APPLICATION->SetTitle("Стандартный вызов выбора клиента");
    //------------------
	use Bitrix\Main\Page\Asset;
	Asset::getInstance()->addJs($APPLICATION->sDirPath . "50_client_chosing/script.js"); 
    Asset::getInstance()->addCss($APPLICATION->sDirPath . "50_client_chosing/style.css");
    //------------------
	CJSCore::Init(array("window", "ajax", "jquery3"));
	\Bitrix\Main\UI\Extension::load("ui.entity-selector");
    
?>

<!-- --------------------- ================= - Вывод копмонента - Заголовок -->
<?php
    $arComponent = $APPLICATION->IncludeComponent(
		"samples:inner.header", 
		".default", 
		[
			"AJAX_MODE" => "N",			
			"SHOW_FILES_MENU" => "Y",
			"SHOW_HEADER_TEXT" => "Y",						
			"HEADER_UNDERLINE" => "Y",			
			"ACTIVE_FILES_MENU" => "Y",
			"HORIZONTAL_POSITION" => "1",
			"RECURSIVE_FILES_MENU" => "Y",
			"COMPONENT_TEMPLATE" => ".default",
			"HEADER_TEXT" => "Пример стандартного вызова выбора клиента",
            "FILES_PATCHES" => "/local/impy/samples/components/50_client_chosing/",					
		],
		false,
	);
?>

<!-- --------------------- ================= - панель кнопок -->
<div id="contact_select_panel">
    <button id="contact_select_button">Добавить в список</button>
</div>

<!-- --------------------- ================= - Панель списка -->
<div id="contact_select_body"></div>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>