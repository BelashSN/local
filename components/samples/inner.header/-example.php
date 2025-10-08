<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
	$APPLICATION->SetTitle("Тест samples:inner.header...");
?>

<!-- --------------------- ================= - Вывод копмонента - (Заголовок + Меню файлов) -->
<?php
	$arComponent = $APPLICATION->IncludeComponent(
		"samples:inner.header", 
		".default", 
		[
			"AJAX_MODE" => "Y",
			"FILES_PATCHES" => "",
			"SHOW_FILES_MENU" => "Y",
			"SHOW_HEADER_TEXT" => "Y",						
			"HEADER_UNDERLINE" => "Y",			
			"ACTIVE_FILES_MENU" => "Y",
			"HORIZONTAL_POSITION" => "1",
			"RECURSIVE_FILES_MENU" => "Y",
			"COMPONENT_TEMPLATE" => ".default",
			"HEADER_TEXT" => "Компонент: Внутренний заголовок (Папка компонента)",					
		],
		false,
	);
	/* -------------------- - Определим режим ajax */
	$ajaxMode = !$arComponent["arParams"]["AJAX_MODE"] ? "N" : $arComponent["arParams"]["AJAX_MODE"];
?>

<!-- --------------------- ================= -  Селектор выбора папки просмотра -->
<br><br>
Выбор папки просмотра&nbsp;
<?php if($ajaxMode != "Y"): ?>
	(недосупно, режим ajax выключен...)
<?php else: ?>
	(только для режима ajax):&nbsp;
	<select id="select_inner_header_dir" onchange="selectInnerHeaderDirChange(this)">
		<option value=""  data-header="Папка компонента" selected>Папка компонента</option>
		<option value="search" data-header="Папка: /search">Папка: /search</option>
		<option value="market|services/help" data-header="Папки: /market | /services/help">Папки: /market | /services/help>
		<option value="localtesting" data-header="Папка: /localtesting">Некорректная папка: /localtesting</option>
	</select>
<?php endif; ?>

<!-- --------------------- ================= - Скрипт обработки выбора папки для режима ajax -->
<script>
	function selectInnerHeaderDirChange(eSelect) {
		/* -------------------- - Создание параметра - текст заголовка */
		let headerText = "Компонент: Внутренний заголовок (";
		if(!eSelect.selectedOptions[0].dataset["header"]) headerText = false;
		else headerText += eSelect.selectedOptions[0].dataset["header"] + ")";

		/* -------------------- - Создание массова параметров */
		let updateParam = {
			patches: eSelect.value,
			header: headerText
		};
		
		/* -------------------- - Вызов функуии обновления компонента */		
		BX.onCustomEvent("globalUpdateMenu", updateParam);
	}
</script>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>