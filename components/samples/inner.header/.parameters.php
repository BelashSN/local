<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    $arComponentParameters = [
        "GROUPS" => [
            "MENU_GROUP" => [
                "NAME" => "Меню файлов",
            ],
            "AJAX_GROUP" => [
                "NAME" => "Режим Ajax",
            ],
        ],

        //-----------------------------------
        "PARAMETERS" => [
            "HORIZONTAL_POSITION" => Array(	
                "PARENT" => "BASE",
                "TYPE" => "LIST",
                "NAME" => "Горизонтальное положение заголовка",
                "DEFAULT" => "Лево",
                "MULTIPLE" => "N",
                "VALUES" => ["Лево", "Право"], 	
            ),
            "SHOW_HEADER_TEXT" => [
                "PARENT" => "BASE",
                "NAME" => "Показывать текст заголовка",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "HEADER_TEXT" => [
                "PARENT" => "BASE",  
                "TYPE" => "STRING",
                "NAME" => "Текст заголовка",
                "DEFAULT" => "Компонент - заголовок страницы",
            ],            
            "HEADER_UNDERLINE" => [
                "PARENT" => "BASE",  
                "NAME" => "Показывать линию подчеркивания",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",
            ],                                               

            //----------------------
            "SHOW_PARAMS_MENU" => [
                "PARENT" => "MENU_GROUP",
                "NAME" => "Показывать меню настроек",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "ADDRESS_PARAMS_MENU" => [
                "PARENT" => "MENU_GROUP",
                "NAME" => "Настройки меню настроек",
                "TYPE" => "STRING",
                "DEFAULT" => ".params.menu.php",                
            ],

            //----------------------
            "SHOW_FILES_MENU" => [
                "PARENT" => "MENU_GROUP",
                "NAME" => "Показывать меню файлов",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",                
            ],
            "ACTIVE_FILES_MENU" => [
                "PARENT" => "MENU_GROUP",  
                "NAME" => "Активировать меню файлов",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",
            ],
            "FILES_PATCHES" => [
                "PARENT" => "MENU_GROUP",                
                "TYPE" => "STRING",
                "NAME" => "Пути меню файлов через символ '|'",
                "DEFAULT" => "",
            ], 
            "RECURSIVE_FILES_MENU" => [
                "PARENT" => "MENU_GROUP",  
                "NAME" => "Рекурсивный поиск файлов в папках",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "Y",
            ],          
            
            //----------------------
            "AJAX_MODE" => [
                "PARENT" => "AJAX_GROUP",
                "NAME" => "Использовать режим ajax",
                "TYPE" => "CHECKBOX",
                "DEFAULT" => "N",                
            ],                     
        ],
    ];
?>
