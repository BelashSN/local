<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); 
    $APPLICATION->SetTitle("IdeaLinks идеи");
    //------------------
	use Bitrix\Main\Page\Asset;	
	Asset::getInstance()->addCss($APPLICATION->sDirPath . "style.css");
    Asset::getInstance()->addCss($APPLICATION->sDirPath . "ideas/style.css");
?>

<!-- --------------------- ================= - Тело страницы -->
<div id="desktop_ideas_body">
    <!-- --------------------- - Вывод копмонента - Логотип страницы -->
    <div id="desktop_ideas_header">
        <?php
            $APPLICATION->IncludeComponent(
                "samples:inner.logo",
                ".default",
                Array(
                    "SHOW_FILES_MENU" => "Y",   
                    "SHOW_LOGO_IMAGE" => "Y",			
                    "LINK_LOGO_IMAGE" => "N",
                    "SHOW_HEADER_TEXT" => "Y",
                    "COMPONENT_TEMPLATE" => ".default",
                    "ALT_IMAGE" => "Императорский дом",
                    "HEADER_TEXT" => "IdeaLinks идеи",
                    "FILES_PATCHES" => $APPLICATION->sDirPath,
                    "LOGO_IMAGE" => "/local/img/impyheadercron.png",
                    "BACKGROUND_IMAGE" => "/local/img/impyheaderback.webp",
                )
            );
        ?>
    </div>

    <!-- --------------------- - Вывод копмонента - Новости по API -->
    <div class="desktop_ideas_content">
        <br />  <br /> <br />
        <hr>
        <br />  <br /> <br />
        <hr>
        <br />  <br /> <br />
        <hr>
        <br />  <br /> <br />
        <hr>
        <br />
        <h2 class="desktop_ideas_content_header">
            Тут обязательно будет список идей...</h2>
        <br />
    </div>
</div>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>