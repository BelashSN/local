<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
	require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
	$APPLICATION->SetTitle("Запросы HTML - JS");
	//------------------
	use Bitrix\Main\Page\Asset;  
    Asset::getInstance()->addCss($APPLICATION->sDirPath . "../../form_n_result.css"); 
    //------------------ - Модуль для окна содержимого файлов
	CJSCore::Init(array("window", "ajax"));
	\Bitrix\Main\UI\Extension::load("ui.entity-selector");
?>

<!-- --------------------- ================= - Получение параметров API dadata -->
<?php 
	$dadata = $_SERVER["DOCUMENT_ROOT"] . "/local_security/security_dadata.txt";
	$dadata = file_get_contents($dadata);
	//------------------ - Если параметр получен 
	if($dadata) {
		$ResСlass = "netology_homeworks_ok";
		$menuActive = "Y";
	} 
	//------------------ - Иначе 
	else {
		$ResСlass = "netology_homeworks_error";
		$menuActive = "N";
	}
?>

<!-- --------------------- ================= - Тело страницы -->
<div id="netology_homeworks_body" >
    <!-- --------------------- - Вывод копмонента - Логотип страницы -->
    <div id="netology_homeworks_header"> 
        <?php
            $APPLICATION->IncludeComponent(
                "samples:inner.logo",
                ".default",
                [                   
                    "AJAX_MODE" => "N",
					"LINK_LOGO_IMAGE" => "Y",                    
                    "SHOW_FILES_MENU" => "Y",
                    "SHOW_LOGO_IMAGE" => "Y", 
                    "SHOW_HEADER_TEXT" => "Y",
					"ACTIVE_FILES_MENU" => $menuActive,					 
					"COMPONENT_TEMPLATE" => ".default",                  	
                    "ALT_IMAGE" => "Императорский дом",                    							
                    "LOGO_IMAGE" => "/local/img/netology_link.png",
					"LOGO_LINK" => "https://netology.ru/development/",
					"HEADER_TEXT" => "Домашнее задание: Запросы HTML - JS",
					"FILES_PATCHES" => $APPLICATION->sDirPath . "|" 
					. $APPLICATION->sDirPath . "../../form_n_result.css", 					                  
                ]
            );
        ?>    
    </div>

    <!-- --------------------- - Панель формы запроса данных -->
    <div id="netology_homeworks_panel"> 
		
	<!-- --------------------- - Форма запроса данных -->
		<form id="netology_homeworks_form">
			<strong  id="netology_homeworks_form_header">
				Информация о стране
			</strong>
			<!------------------------>
			<div class="netology_homeworks_input"> 
				<p>Укажите страну поиска<strong> *</strong></p>
				<input type="text" id="netology_country_code" value=""><br>	
			</div>		
			<!------------------------>
			<input type="submit" id="netology_submit" name="submit" value="Запросить данные"
				<?php if($menuActive != "Y") echo "disabled" ?>
			>
		</form> 
		
		<!------------------------ - Доп. секция  описания формы -->
		<div id="netology_homeworks_form_description" >
			Страну необходимо указать: 
			<br>либо в виде числового кода (например 643),
			<br>либо в виде наименования (например Казахстан),
			<br>либо в виде двухбуквенного или трехбуквенного кода (например: US, GBR)
		</div>
    </div> 

    <!-- --------------------- - Панель вывода результата запроса -->
    <div id="netology_homeworks_result" class="<?=$ResСlass?>"> 
        <!-- --------------------- - Результат запроса по-умолчанию -->
		<strong id="netology_homeworks_caption">
			<?php if($menuActive == "Y"): ?>
				Запрос данных не производился...
			<?php else: ?>
				Ошибка подготовки страницы:
			<?php endif; ?>
		</strong>
		<!-- --------------------- - Вывод ошибки подготовки запроса -->
		<div id="netology_homeworks_text">
			<?php if($menuActive != "Y") echo "Ошибка получения token-api" ?>
		</div>  
    </div>
</div>

<!-- --------------------- ================= - Передадим в JS параметры API dadata -->
<script> dadata = "<?=$dadata?>"; </script>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php
	Asset::getInstance()->addJs($APPLICATION->sDirPath . "script.js"); 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>