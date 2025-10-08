<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
    $APPLICATION->SetTitle("Примеры создания собственных компонентов");
	//------------------ - Новый вариант подключения js-css
	use Bitrix\Main\Page\Asset;
	Asset::getInstance()->addJs($APPLICATION->sDirPath . "script.js"); 
    Asset::getInstance()->addCss($APPLICATION->sDirPath . "style.css"); 
    //------------------ - Модуль для окна содержимого файлов
	CJSCore::Init(array("window", "ajax"));
	\Bitrix\Main\UI\Extension::load("ui.entity-selector");
?>

<!-- --------------------- ================= - Тело страницы -->
<div id="samples_components_body">
    <!-- --------------------- - Вывод копмонента - Логотип страницы -->
    <div id="samples_components_header"> 
        <?php
            $APPLICATION->IncludeComponent(
                "samples:inner.logo",
                ".default",
                [                   
                    "LINK_LOGO_IMAGE" => "N",                    
                    "SHOW_FILES_MENU" => "N",
                    "SHOW_LOGO_IMAGE" => "Y", 
                    "SHOW_HEADER_TEXT" => "N",                   	
                    "ALT_IMAGE" => "Императорский дом",
                    "COMPONENT_TEMPLATE" => ".default",		
                    "LOGO_IMAGE" => "/local/img/impyheadercron.png",
                    "BACKGROUND_IMAGE" => "/local/img/impyheaderback.webp",                   
                ]
            );
        ?>    
    </div>

    <!-- --------------------- - Динамичесткое левое меню доступных компонентов -->
    <div id= "samples_components_content_menu"> 
        <ol id="samples_round_menu" class="samples_round_menu_rounded">
            <?php require_once "round_menu.php"; ?>
        </ol> 
    </div> 

    <!-- --------------------- - Правый блок вывода выбранного примера компонента -->
    <div id="samples_components_result_block"> 
        <?php           
            $errorText = false;
            $filesError = true;
            $headerText = "Компонент для просмотра не выбран...";
            //------------------ - Текст
            if($_GET["example"]) {               
                $headerText = "Компонент для просмотра не определен...";
                $examplePatch = "./" . $_GET["example"] . "/example_patch.md";
                $errorText = "Ошибка: путь копмонента для просмотра не обнаружен...";
                
                //------------------ - Текст
                if(file_exists($examplePatch)) {
                    try {
                        $componentPatch = file_get_contents($examplePatch);                       
                        require_once $_SERVER["DOCUMENT_ROOT"] . $componentPatch;
                        $filesError = false;
                    }
                    //------------------ - Текст
                    catch (Exception $e) {
                        $errorText = "Ошибка: " + $e->getMessage();
                    }
                }
            }
        ?>

        <!-- --------------------- - Вывод копмонента - Пустой заголовок -->
        <?php if($filesError): ?>
            <!-- --------------------- - Вывод копмонента - Пустой заголовок -->
            <?php
                $arComponent = $APPLICATION->IncludeComponent(
                    "samples:inner.header", 
                    ".default", 
                    [
                        "AJAX_MODE" => "N",
                        "SHOW_FILES_MENU" => "Y",
                        "SHOW_HEADER_TEXT" => "Y",                      			
                        "HEADER_UNDERLINE" => "Y",
                        "ACTIVE_FILES_MENU" => "N",
                        "HORIZONTAL_POSITION" => "1",
                        "HEADER_TEXT" => $headerText,
                        "RECURSIVE_FILES_MENU" => "N",
                        "COMPONENT_TEMPLATE" => ".default",
                        "FILES_PATCHES" => $APPLICATION->sDirPath,	
                    ], false,
                );
            ?>

            <!-- --------------------- - Вывод копмонента - Пустой заголовок -->
            <?php if($errorText): ?>
                <div id="samples_components_result" class="components_result_error">
                    <?=$errorText?>
                </div>
                <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>