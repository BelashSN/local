<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
    /**
    * @var array $arParams
    * @var array $arResult
    * @var CMain $APPLICATION
    * @var CBitrixComponent $component
    * @var CBitrixComponentTemplate $this
    */
?>

<!-- ------------- Инициализация глобальных переменных компонента для ajax -->
<?php if ($arParams["AJAX_MODE"] === "Y"): 
    //------------------ // - если AJAX_MODE подключим скрипт ajax.js 
    Bitrix\Main\Page\Asset::getInstance()->addJs($arResult["AJAX_PATH"]); ?>
<?php endif; ?>

<!-- ------------------ message глобальных переменных -->
<script>
    BX.message({
        arParams_horizontal: <?=\Bitrix\Main\Web\Json::encode($arParams)?>,
        arResult_horizontal: <?=\Bitrix\Main\Web\Json::encode($arResult)?>
    });
</script>

<!-- ------------------------------------- вывод компонента на страницу -->
<div id="samples_user_card_id-horizontal">    
    <!-- ------------------ панель - avatar пользователя -->
    <div class="samples_user_card_avatar-horizontal">
        <img id="samples_user_card_avatar_id-horizontal"
            class="samples_user_card_avatar_img-horizontal"
            <?php if (isset($arResult["PERSONAL_PHOTO_SRC"])): ?>
                src="<?=$arResult["PERSONAL_PHOTO_SRC"]?>"
            <?php else: ?>
                src="<?=$arResult["DEFAULT_PHOTO_SRC"]?>"
            <?php endif; ?>
            alt="&nbsp; Нет фото пользователя...">        
    </div>    
    <!-- ------------------ панель - информация о пользователе -->    
    <div class="samples_user_card_info-horizontal">
        <!-- ------------------ имя пользователя --> 
        <h2 id="samples_user_card_name_id-horizontal"
            class="samples_user_card_name-horizontal"> 
            <?=$arResult["NAME"]?> <?=$arResult["LAST_NAME"]?>
        </h2>
        <!-- ------------------ логин пользователя --> 
        <p id="samples_user_card_login_label_id-horizontal">
            <span class="samples_user_card_label-horizontal">login: </span>
            <strong id="samples_user_card_login_id-horizontal"
                class="samples_user_card_login-horizontal"> 
                <?=$arResult["LOGIN"]?>
            </strong>
        </p>
        <!-- ------------------ email пользователя -->                 
        <?php if ($arParams["SHOW_EMAIL"] === "Y"): ?>
            <p id="samples_user_card_email_label_id-horizontal"
                class="samples_user_card_label-horizontal">
                <span>email: </span>
                <a href="" id="samples_user_card_email_id-horizontal">
                    <?=$arResult["EMAIL"]?>
                </a>
            </p>
        <?php endif; ?>
    </div>
</div>

