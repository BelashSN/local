<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    $arComponentParameters = [
        "GROUPS" => [
            "LOGO_GROUP" => [
                "NAME" => "Параметры логотипа",
            ],
        ],
        "PARAMETERS" => [
            "BACKGROUND_IMAGE" => [
                "PARENT" => "BASE",                
                "NAME" => "Изображение заголовка",
                "TYPE" => "FILE",
                "DEFAULT" => "/local/img/default_page_header.png",
            ],
            "SHOW_HEADER_TEXT" => [
                "PARENT" => "BASE",
                "NAME" => "Показывать текст заголовка",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "N",                
            ],
            "HEADER_TEXT" => [
                "PARENT" => "BASE",  
                "TYPE" => "STRING",
                "NAME" => "Текст заголовка",
                "DEFAULT" => "",
            ],
            "SHOW_FILES_MENU" => [
                "PARENT" => "BASE",
                "NAME" => "Показывать меню файлов",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "SHOW_PARAMS_MENU" => [
                "PARENT" => "BASE",
                "NAME" => "Показывать меню параметров",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "FILES_PATCHES" => [
                "PARENT" => "BASE",                
                "TYPE" => "STRING",
                "NAME" => "Пути меню файлов через символ '|'",
                "DEFAULT" => "",
            ],


            //-----------------------------------
            "SHOW_LOGO_IMAGE" => [
                "PARENT" => "LOGO_GROUP",
                "NAME" => "Показывать логотип",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "LOGO_IMAGE" => [
                "PARENT" => "LOGO_GROUP",
                "NAME" => "Изображение логотипа",
                "TYPE" => "FILE",               
                "DEFAULT" => "/local/img/impyheadercron.png",
            ],
            "ALT_IMAGE" => [
                "PARENT" => "LOGO_GROUP",
                "NAME" => "Alt изображения логотипа",
                "TYPE" => "STRING", 
                "DEFAULT" => "Логотип страницы",
            ],
            "LINK_LOGO_IMAGE" => [
                "PARENT" => "LOGO_GROUP",
                "NAME" => "Логотип - это ссылка",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "LOGO_LINK" => [
                "PARENT" => "LOGO_GROUP",
                "NAME" => "Ссылка логотипа",
                "TYPE" => "STRING",
                "DEFAULT" => "",
            ],
        ],
    ];
?>
