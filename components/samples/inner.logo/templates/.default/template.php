<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    /** Подключаемые параметры
    * @var array $arParams
    * @var array $arResult
    * @var CMain $APPLICATION
    * @var CBitrixComponent $component
    * @var CBitrixComponentTemplate $this
    */
?>

<!-- --------------------- ================= - Определим в JS наличие меню файлов -->
 <?php $showMenu = $arParams["SHOW_FILES_MENU"] == "Y" || $arParams["SHOW_PARAMS_MENU"] == "Y" || $arParams["SHOW_HEADER_TEXT"] == "Y"  ?>
<script> showFilesMenu = '<?=$showMenu?>'; </script>

<!-- --------------------- ================= - Блок вывода внутреннего логотипа -->
<div id="samples_inner_logo" style="background-image: url('<?=$arResult["BACKGROUND_IMAGE"]?>');"
    <?php if(!$arResult["EXIST_BACKGROUND"]): ?>
        class="samples_inner_logo_nobackground"
    <?php endif; ?>       
    >
    <!-- ----------------------- - Вывод картинки-ссылки внутреннего логотипа -->
    <?php if($arResult["LINK_LOGO_IMAGE"] == "Y"): ?>
        <a href=<?=$arResult["LOGO_LINK"]?> target="_blank"> 
            <img id="samples_inner_logo_img" src=<?=$arParams["LOGO_IMAGE"]?> alt=<?=$arParams["ALT_IMAGE"]?>>
        </a>            
    <?php else: ?>
        <img id="samples_inner_logo_img" src=<?=$arParams["LOGO_IMAGE"]?> alt=<?=$arParams["ALT_IMAGE"]?>>
    <?php endif; ?>

    <!-- ----------------------- - Вывод меню фалов внутреннего логотипа -->
    <div id="samples_inner_logo_menu" class="samples_il_menu" style="display: none;">
        <?php  if($showMenu)
            $APPLICATION->IncludeComponent(
                "samples:inner.header", 
                ".default", 
                [                    
                    "AJAX_MODE" => "N",
                    "HEADER_UNDERLINE" => "N",
                    "HORIZONTAL_POSITION" => "1", // - Право
                    "RECURSIVE_FILES_MENU" => "Y",
                    "COMPONENT_TEMPLATE" => ".default",  
                    "HEADER_TEXT" => $arParams["HEADER_TEXT"],			                    
                    "FILES_PATCHES" => $arResult["FILES_PATCHES"],
                    "SHOW_FILES_MENU" => $arParams["SHOW_FILES_MENU"],
                    "SHOW_PARAMS_MENU" => $arParams["SHOW_PARAMS_MENU"],
                    "ACTIVE_FILES_MENU" => $arParams["SHOW_FILES_MENU"],                    
                    "SHOW_HEADER_TEXT" => $arParams["SHOW_HEADER_TEXT"],		
                ],
            ); 
        ?>
    </div>
</div>

<!-- --------------------- ================= - Если есть вывод меню файлов, переопределим его стили -->
<script>
    BX.ready(() => {
        if(showFilesMenu) {
            BX.addClass(BX("samples_inner_header"), "inner_logo_header");
            BX.addClass(BX("samples_inner_button_menu"), "inner_logo_button");
            BX.findChildren(BX("air-workarea-content"), {class: "samples_il_menu"}, true, true)
            .forEach(element => BX.show(element));
        }
    });
</script>
