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
        defaultPhotoCrs: "<?=$arResult["DEFAULT_PHOTO_SRC"]?>",
        arParams_default: <?=\Bitrix\Main\Web\Json::encode($arParams)?>,
        arResult_default: <?=\Bitrix\Main\Web\Json::encode($arResult)?>
    });
</script>

<!-- ------------------------------------- вывод компонента на страницу -->
<div id="samples_user_card_id-default">    
    <!-- ------------------ панель - avatar пользователя -->
    <div class="samples_user_card_avatar-default">
        <img id="samples_user_card_avatar_id-default"
            class="samples_user_card_avatar_img-default"
            <?php if(isset($arResult["PERSONAL_PHOTO_SRC"])): ?>
                src="<?=$arResult["PERSONAL_PHOTO_SRC"]?>"
            <?php else: ?>
                src="<?=$arResult["DEFAULT_PHOTO_SRC"]?>"
            <?php endif; ?>
            alt="&nbsp; Нет фото пользователя...">        
    </div>    
    <!-- ------------------ панель - информация о пользователе -->    
    <div class="samples_user_card_info-default">
        <!-- ------------------ имя пользователя --> 
        <h2 id="samples_user_card_name_id-default"
            class="samples_user_card_name-default"> 
            <?=$arResult["NAME"]?> <?=$arResult["LAST_NAME"]?>
        </h2>
        <!-- ------------------ логин пользователя --> 
        <p id="samples_user_card_login_label_id-default">
            <span class="samples_user_card_label-default">login: </span>
            <strong id="samples_user_card_login_id-default"
                class="samples_user_card_login-default"> 
                <?=$arResult["LOGIN"]?>
            </strong>
        </p>
        <!-- ------------------ email пользователя -->                 
        <?php if ($arParams["SHOW_EMAIL"] === "Y"): ?>
            <p id="samples_user_card_email_label_id-default"
                class="samples_user_card_label-default">
                <span>email: </span>
                <a href="" id="samples_user_card_email_id-default">
                    <?=$arResult["EMAIL"]?>
                </a>
            </p>
        <?php endif; ?>
    </div>
</div>

