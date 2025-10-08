<?php
    /* ------------- если передан параметр -- */
    if($_POST["queryData"]) {
        /* ------------- декодируем переданный массив -- */
        $currentData = json_decode($_POST["queryData"], true);
        
        /* ------------- сохраним в параметр сеанса новый userId -- */
        session_start();
        $_SESSION[$currentData["SESSION_PARAM"]] = $currentData["USER_ID"];

        /* ------------- подключим bx окружение и получим новые данные пользователя -- */
        require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
        $newUser = \Bitrix\Main\UserTable::query()
        ->setSelect([
            "LOGIN", "NAME", "LAST_NAME",
            "EMAIL", "PERSONAL_PHOTO",
        ])
        ->where("ID", $currentData["USER_ID"])
        ->fetch();
        ////////////////////if( $currentData["USER_ID"] == 1) $newUser = [];
       
        /* ------------- если не удалось получить новые данные пользователя -- */
        if (empty($newUser)) {
            $newUser["ERROR"] = "Не найден (" . "Id: " . $currentData["USER_ID"] . ")";
            $newUser["PERSONAL_PHOTO_SRC"] = $currentData["DEFAULT_PHOTO_SRC"];
        }
        /* ------------- иначе получим путь до аватара пользователя -- */
        else {
            $newPhotoSrc = \CFile::GetPath($newUser["PERSONAL_PHOTO"]);
            $newUser["PERSONAL_PHOTO_SRC"] = ! $newPhotoSrc ? $currentData["DEFAULT_PHOTO_SRC"] :  $newPhotoSrc;
        }

        /* ------------- сформируем и вернем результат -- */
        $newUser += $currentData;
        unset($newUser["PERSONAL_PHOTO"]);
        die(json_encode($newUser));
    }