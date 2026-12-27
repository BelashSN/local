<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
    
    /** Подключаемые параметры
    * @var array $arParams
    * @var array $arResult
    * @var CMain $APPLICATION
    * @var CBitrixComponent $component
    * @var CBitrixComponentTemplate $this
    */

    /* ------------------ - Подключаем скрипт и стили меню файлов */
    use Bitrix\Main\Page\Asset;
    Asset::getInstance()->AddJS($component->__path . "/alax.js");
    
     /* ------------------ - Подключаем модуль диалогового окна */
	CJSCore::Init(array("window"));
	\Bitrix\Main\UI\Extension::load("ui.entity-selector");
?>

<!-- --------------------- ================= - message глобальных переменных -->
<script>
    BX.message({
        arParams: <?=\Bitrix\Main\Web\Json::encode($arParams)?>,
        arResult: <?=\Bitrix\Main\Web\Json::encode($arResult)?>
    });
</script>

<!-- --------------------- ================= - Блок вывода внутреннего заголовка -->
<div id="samples_inner_header">
    <!-- ------------------------ Вывод меню файлов -->
     <?php if($arParams["SHOW_FILES_MENU"] == "Y"): ?>
        <strong id="samples_inner_button_menu" 
        <?php if($arParams["HORIZONTAL_POSITION"] == 0): ?>
            class="left_inner_button_menu"
        <?php else: ?>
            class="right_inner_button_menu"
        <?php endif ?> 
            >☰
        </strong> 
    <?php endif ?>  
    <!-- ------------------------ Вывод меню файлов -->
     <?php if($arParams["SHOW_PARAMS_MENU"] == "Y"): ?>
        <strong id="params_inner_button_menu" 
        <?php if($arParams["HORIZONTAL_POSITION"] == 0): ?>
            class="left_inner_button_menu"
        <?php else: ?>
            class="right_inner_button_menu"
        <?php endif ?> 
            >⚙
        </strong> 
    <?php endif ?>   
    
    <!-- ------------------------ Вывод текста заголовка -->
    <?php if($arParams["SHOW_HEADER_TEXT"] == "Y" && isset($arParams["HEADER_TEXT"])): ?>
        <h4 id="samples_inner_header_text"
        <?php if($arParams["HORIZONTAL_POSITION"] == 0): ?>
            class="left_inner_header_text"
        <?php else: ?>
            class="right_inner_header_text"
        <?php endif ?> 
            ><?=$arParams["HEADER_TEXT"]?>
        </h4> 
    <?php endif ?>       
</div>

<!-- --------------------- ================= - Блок вывода подчеркивания заголовка -->
<?php if($arParams["HEADER_UNDERLINE"] == "Y"): ?>
    <hr> 
<?php endif ?>

<!-- --------------------- ================= - Блок вывода формы меню параметров" -->
<div id="params_inner_menu_dropdown" style="display: none;"
    <?php if($arParams["HORIZONTAL_POSITION"] == 0): ?>
        class="left_inner_menu_dropdown"
    <?php else: ?>
        class="right_inner_menu_dropdown"
    <?php endif ?> 
    >
    <?php if ($arParams["SHOW_PARAMS_MENU"] == "Y") {
        $menuList = "";
        // --------------
        if (count($arResult["MENU_PARAMS"]) > 0) {
            foreach($arResult["MENU_PARAMS"] as $param) {
                $iconStyle = !empty($param['img'])  ? ' style="--icon: \'' . htmlspecialchars($param['img']) . '\';"' : '';
                $menuList .= '<li id="' . htmlspecialchars($param['name']) . '" onclick="' . htmlspecialchars($param['onClick']) . '"' . $iconStyle . '>'
                . htmlspecialchars($param['name']) . '</li> '; 
            }
        }
        // --------------
        if ($arParams["SHOW_FILES_MENU"] == "Y" && $arResult["isFileDatas"]) {
            $menuList .= !$menuList ? "" : "<hr/>";
            $menuList .= "<li id=VisibleFl onclick='openHeaderMenu(this)'> Показать меню файлов</li> ";
        }
        // --------------
        if (!$menuList):  ?>
            <script> BX.ready(() => { BX.hide(BX("params_inner_button_menu")); }) </script>
        <?php endif;
        // --------------
        echo $menuList;
    } ?>
</div>

<!-- --------------------- ================= - Блок вывода формы меню файлов -->
<div id="samples_inner_menu_dropdown" style="display: none;"
    <?php if($arParams["HORIZONTAL_POSITION"] == 0): ?>
        class="left_inner_menu_dropdown"
    <?php else: ?>
        class="right_inner_menu_dropdown"
    <?php endif ?> 
    >
    <?php if($arResult["isFileDatas"]) {
        $menuList = "";
        foreach($arResult["fileNames"] as $fileId=>$fileName) {
            $menuList .= "<li id='" . $fileId . "' onclick='openHeaderMenu(this)'>" . $fileName . "</li> ";
        }
        echo $menuList;
    } ?>
</div>

