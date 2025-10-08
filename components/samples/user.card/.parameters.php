<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    /* -------------------------------- */
    $arComponentParameters = [
         /* --------------- */
        "GROUPS" => [
            "USER_CARD_ID" => [
                "NAME" => "Фиксированный ID пользователя",
            ],
            "USER_CARD_MINID" => [
                "NAME" => "Минимальный ID пользователя (отключает фиксированный)",
            ],
            "USER_CARD_OTHERS" => [
                "NAME" => "Прочие параметры",
            ],
        ],
        /* --------------- */
        "PARAMETERS" => [        
            "USER_ID" => [
                "NAME" => "Идентификатор пользователя",
                "PARENT" => "USER_CARD_ID",
                "TYPE" => "NUMBER",                
                "HIDDEN" => "N",
            ],
            "MIN_USER_ID" => [
                "NAME" => "Использовать минимальный ID пользователя",
                "PARENT" => "USER_CARD_MINID",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "N",                
            ],
            "AJAX_MODE" => [
                "NAME" => "Использовать режим ajax",
                "PARENT" => "USER_CARD_OTHERS",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "SHOW_EMAIL" => [
                "NAME" => "Показывать email",
                "PARENT" => "USER_CARD_OTHERS",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],            
        ],
    ];
?>
